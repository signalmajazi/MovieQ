import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  FlatList,
  Pressable,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';

import { getMovies } from '../api';
import MovieCard from '../components/MovieCard';
import { EmptyView, ErrorView, LoadingView } from '../components/StateView';
import { colors, radius } from '../theme';

const TYPES = [
  { key: '', label: 'همه' },
  { key: 'movie', label: 'فیلم' },
  { key: 'series', label: 'سریال' },
];

export default function SearchScreen({ navigation, route }) {
  const initial = (route && route.params) || {};
  const [query, setQuery] = useState(initial.q || '');
  const [type, setType] = useState(initial.type || '');
  const [genre, setGenre] = useState(initial.genre || '');
  const [page, setPage] = useState(1);
  const [items, setItems] = useState([]);
  const [pages, setPages] = useState(0);
  const [loading, setLoading] = useState(false);
  const [loadingMore, setLoadingMore] = useState(false);
  const [error, setError] = useState('');
  const [touched, setTouched] = useState(Boolean(initial.q || initial.type || initial.genre));
  const requestId = useRef(0);
  const timer = useRef(null);

  const fetchResults = useCallback(
    async (nextPage, append) => {
      const currentId = ++requestId.current;
      if (append) {
        setLoadingMore(true);
      } else {
        setLoading(true);
        setError('');
      }
      try {
        const data = await getMovies({
          search: query.trim(),
          type,
          genre,
          page: nextPage,
          per_page: 18,
        });
        if (currentId !== requestId.current) {
          return;
        }
        const nextItems = (data && data.items) || [];
        setItems((prev) => (append ? prev.concat(nextItems) : nextItems));
        setPages((data && data.pages) || 0);
        setPage(nextPage);
      } catch (err) {
        if (currentId !== requestId.current) {
          return;
        }
        setError((err && err.message) || 'جست‌وجو انجام نشد.');
        if (!append) {
          setItems([]);
        }
      } finally {
        if (currentId === requestId.current) {
          setLoading(false);
          setLoadingMore(false);
        }
      }
    },
    [query, type, genre]
  );

  const runSearch = useCallback(
    (nextPage = 1, append = false) => {
      setTouched(true);
      fetchResults(nextPage, append);
    },
    [fetchResults]
  );

  useEffect(() => {
    if (timer.current) {
      clearTimeout(timer.current);
    }
    if (!query.trim() && !type && !genre) {
      setItems([]);
      setTouched(false);
      setPages(0);
      return undefined;
    }
    timer.current = setTimeout(() => {
      runSearch(1, false);
    }, 450);
    return () => {
      if (timer.current) {
        clearTimeout(timer.current);
      }
    };
  }, [query, type, genre, runSearch]);

  useEffect(() => {
    const params = (route && route.params) || {};
    if (params.q !== undefined) {
      setQuery(params.q || '');
    }
    if (params.type !== undefined) {
      setType(params.type || '');
    }
    if (params.genre !== undefined) {
      setGenre(params.genre || '');
    }
  }, [route && route.params]);

  const loadMore = () => {
    if (loading || loadingMore || page >= pages) {
      return;
    }
    runSearch(page + 1, true);
  };

  const header = (
    <View>
      <View style={styles.searchBox}>
        <Text style={styles.searchIcon}>⌕</Text>
        <TextInput
          value={query}
          onChangeText={setQuery}
          placeholder="نام فیلم، سریال یا بازیگر…"
          placeholderTextColor={colors.muted}
          style={styles.input}
          returnKeyType="search"
          onSubmitEditing={() => runSearch(1, false)}
          autoCorrect={false}
          clearButtonMode="while-editing"
        />
        {query ? (
          <Pressable onPress={() => setQuery('')} hitSlop={10} style={styles.clearBtn}>
            <Text style={styles.clearText}>✕</Text>
          </Pressable>
        ) : null}
      </View>

      <View style={styles.filters}>
        {TYPES.map((item) => {
          const active = type === item.key;
          return (
            <Pressable
              key={item.key || 'all'}
              onPress={() => setType(item.key)}
              style={[styles.chip, active && styles.chipActive]}
            >
              <Text style={[styles.chipText, active && styles.chipTextActive]}>{item.label}</Text>
            </Pressable>
          );
        })}
        {genre ? (
          <Pressable onPress={() => setGenre('')} style={[styles.chip, styles.chipActive]}>
            <Text style={[styles.chipText, styles.chipTextActive]}>ژانر: {genre} ✕</Text>
          </Pressable>
        ) : null}
      </View>
    </View>
  );

  let body;
  if (!touched) {
    body = (
      <EmptyView
        title="جست‌وجو کنید"
        message="نام فیلم یا سریال موردنظرتان را بنویسید یا نوع محتوا را انتخاب کنید."
      />
    );
  } else if (loading && !items.length) {
    body = <LoadingView label="در حال جست‌وجو…" />;
  } else if (error && !items.length) {
    body = <ErrorView message={error} onRetry={() => runSearch(1, false)} />;
  } else if (!items.length) {
    body = (
      <EmptyView
        title="نتیجه‌ای پیدا نشد"
        message="عبارت دیگری را امتحان کنید یا فیلترها را بردارید."
      />
    );
  } else {
    body = (
      <FlatList
        data={items}
        keyExtractor={(item) => String(item.id)}
        numColumns={2}
        columnWrapperStyle={styles.gridRow}
        contentContainerStyle={styles.grid}
        renderItem={({ item }) => (
          <MovieCard
            item={item}
            width={undefined}
            style={styles.gridCard}
            onPress={(selected) =>
              navigation.navigate('Details', { id: selected.id, item: selected })
            }
          />
        )}
        onEndReachedThreshold={0.5}
        onEndReached={loadMore}
        ListFooterComponent={
          loadingMore ? <LoadingView label="در حال بارگذاری بیشتر…" /> : null
        }
        keyboardShouldPersistTaps="handled"
      />
    );
  }

  return (
    <View style={styles.screen}>
      {header}
      <View style={styles.flex}>{body}</View>
    </View>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: colors.bg,
  },
  flex: {
    flex: 1,
  },
  searchBox: {
    flexDirection: 'row',
    alignItems: 'center',
    marginHorizontal: 16,
    marginTop: 10,
    paddingHorizontal: 12,
    borderRadius: radius.md,
    backgroundColor: colors.surface,
    borderWidth: 1,
    borderColor: colors.borderStrong,
  },
  searchIcon: {
    color: colors.accent,
    fontSize: 20,
    marginEnd: 8,
  },
  input: {
    flex: 1,
    color: colors.text,
    fontSize: 14,
    paddingVertical: 11,
    textAlign: 'right',
    writingDirection: 'rtl',
  },
  clearBtn: {
    paddingHorizontal: 6,
  },
  clearText: {
    color: colors.muted,
    fontSize: 13,
  },
  filters: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    paddingHorizontal: 16,
    marginTop: 12,
    marginBottom: 4,
  },
  chip: {
    borderRadius: 999,
    paddingHorizontal: 14,
    paddingVertical: 7,
    backgroundColor: colors.surface2,
    borderWidth: 1,
    borderColor: colors.border,
  },
  chipActive: {
    backgroundColor: 'rgba(247,183,51,0.16)',
    borderColor: 'rgba(247,183,51,0.55)',
  },
  chipText: {
    color: colors.muted,
    fontSize: 12,
  },
  chipTextActive: {
    color: colors.accent,
    fontWeight: '700',
  },
  grid: {
    paddingHorizontal: 16,
    paddingTop: 12,
    paddingBottom: 30,
  },
  gridRow: {
    gap: 12,
  },
  gridCard: {
    flex: 1,
    marginEnd: 0,
    marginBottom: 16,
  },
});
