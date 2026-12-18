/**
 * Watchlist context.
 *
 * Works offline-first: items are cached in AsyncStorage, and when the user has
 * saved WordPress Application Password credentials the list is also synced with
 * the `namafilm/v1/watchlist` REST endpoint.
 */
import React, {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useRef,
  useState,
} from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';

import {
  addToServerWatchlist,
  getMovies,
  getServerWatchlist,
  isAuthConfigured,
  removeFromServerWatchlist,
  subscribeSettings,
} from './api';

const KEY_ITEMS = 'nf_watchlist_snapshots_v1';
const KEY_IDS = 'nf_watchlist_ids_v1';

const WatchlistContext = createContext(null);

async function readJson(key, fallback) {
  try {
    const raw = await AsyncStorage.getItem(key);
    if (!raw) {
      return fallback;
    }
    const parsed = JSON.parse(raw);
    return parsed == null ? fallback : parsed;
  } catch (e) {
    return fallback;
  }
}

async function writeJson(key, value) {
  try {
    await AsyncStorage.setItem(key, JSON.stringify(value));
  } catch (e) {
    /* ignore storage failures */
  }
}

function toSnapshot(apiItem) {
  return {
    id: apiItem.id,
    title: apiItem.title || '',
    poster: apiItem.poster || '',
    url: apiItem.permalink || '',
    year: apiItem.year || '',
    rating: apiItem.imdb_rating || '',
    type_label: apiItem.type_label || '',
  };
}

function normalizeIds(ids) {
  return Array.from(new Set((ids || []).map((id) => Number(id)).filter((id) => id > 0)));
}

export function WatchlistProvider({ children }) {
  const [items, setItems] = useState([]);
  const [ready, setReady] = useState(false);
  const [syncMessage, setSyncMessage] = useState('');
  const itemsRef = useRef([]);
  const syncingRef = useRef(false);

  useEffect(() => {
    itemsRef.current = items;
  }, [items]);

  const persist = useCallback(async (nextItems) => {
    await writeJson(KEY_ITEMS, nextItems);
    await writeJson(
      KEY_IDS,
      nextItems.map((item) => item.id)
    );
  }, []);

  const syncFromServer = useCallback(
    async (currentItems) => {
      if (!isAuthConfigured() || syncingRef.current) {
        return;
      }
      syncingRef.current = true;
      try {
        const serverIds = normalizeIds(await getServerWatchlist());
        const snapshots = new Map(currentItems.map((item) => [Number(item.id), item]));
        const missing = serverIds.filter((id) => !snapshots.has(id));

        let details = [];
        if (missing.length) {
          try {
            const data = await getMovies({
              include: missing.slice(0, 50).join(','),
              per_page: 50,
            });
            details = (data.items || []).map(toSnapshot);
          } catch (e) {
            details = [];
          }
        }
        details.forEach((snapshot) => {
          snapshots.set(Number(snapshot.id), snapshot);
        });

        const merged = serverIds
          .map((id) => snapshots.get(id))
          .filter(Boolean);
        // Keep local-only items that were added offline while disconnected.
        currentItems.forEach((item) => {
          if (!serverIds.includes(Number(item.id))) {
            merged.push(item);
          }
        });

        itemsRef.current = merged;
        setItems(merged);
        await persist(merged);
        setSyncMessage('');
      } catch (error) {
        setSyncMessage((error && error.message) || 'همگام‌سازی با سرور انجام نشد.');
      } finally {
        syncingRef.current = false;
      }
    },
    [persist]
  );

  useEffect(() => {
    let active = true;
    (async () => {
      const cached = await readJson(KEY_ITEMS, []);
      const cachedIds = normalizeIds(await readJson(KEY_IDS, []));
      let initial = Array.isArray(cached) ? cached : [];
      if (cachedIds.length) {
        const known = new Set(initial.map((item) => Number(item.id)));
        const missingIds = cachedIds.filter((id) => !known.has(id));
        if (missingIds.length) {
          try {
            const data = await getMovies({ include: missingIds.join(','), per_page: 50 });
            initial = initial.concat((data.items || []).map(toSnapshot));
          } catch (e) {
            /* offline */
          }
        }
        initial = initial.filter((item) => cachedIds.includes(Number(item.id)));
      }
      if (!active) {
        return;
      }
      itemsRef.current = initial;
      setItems(initial);
      setReady(true);
      await syncFromServer(initial);
    })();
    return () => {
      active = false;
    };
  }, [syncFromServer]);

  useEffect(() => {
    const unsubscribe = subscribeSettings(() => {
      if (isAuthConfigured()) {
        syncFromServer(itemsRef.current);
      } else {
        setSyncMessage('');
      }
    });
    return unsubscribe;
  }, [syncFromServer]);

  const has = useCallback(
    (id) => itemsRef.current.some((item) => Number(item.id) === Number(id)),
    []
  );

  const toggle = useCallback(
    async (item) => {
      const id = Number(item && item.id);
      if (!id) {
        return false;
      }
      const exists = itemsRef.current.some((entry) => Number(entry.id) === id);
      const next = exists
        ? itemsRef.current.filter((entry) => Number(entry.id) !== id)
        : [toSnapshot(item), ...itemsRef.current];

      itemsRef.current = next;
      setItems(next);
      await persist(next);

      if (isAuthConfigured()) {
        try {
          const ids = exists
            ? await removeFromServerWatchlist(id)
            : await addToServerWatchlist(id);
          const serverIds = normalizeIds(ids);
          const snapshots = new Map(next.map((entry) => [Number(entry.id), entry]));
          const reconciled = next.filter((entry) => serverIds.includes(Number(entry.id)));
          serverIds.forEach((serverId) => {
            if (!reconciled.some((entry) => Number(entry.id) === serverId)) {
              const snapshot = snapshots.get(serverId);
              if (snapshot) {
                reconciled.push(snapshot);
              }
            }
          });
          itemsRef.current = reconciled;
          setItems(reconciled);
          await persist(reconciled);
          setSyncMessage('');
        } catch (error) {
          setSyncMessage((error && error.message) || 'ذخیره در سرور انجام نشد؛ تغییر به‌صورت محلی ذخیره شد.');
        }
      }
      return !exists;
    },
    [persist]
  );

  const remove = useCallback(
    async (id) => {
      const target = itemsRef.current.find((entry) => Number(entry.id) === Number(id));
      if (target) {
        await toggle(target);
      }
    },
    [toggle]
  );

  const refresh = useCallback(async () => {
    await syncFromServer(itemsRef.current);
  }, [syncFromServer]);

  const value = useMemo(
    () => ({ items, ready, has, toggle, remove, refresh, syncMessage }),
    [items, ready, has, toggle, remove, refresh, syncMessage]
  );

  return <WatchlistContext.Provider value={value}>{children}</WatchlistContext.Provider>;
}

export function useWatchlist() {
  const context = useContext(WatchlistContext);
  if (!context) {
    throw new Error('useWatchlist must be used inside WatchlistProvider');
  }
  return context;
}
