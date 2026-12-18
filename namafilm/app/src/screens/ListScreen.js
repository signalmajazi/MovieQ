import React, { useCallback, useEffect, useState } from 'react';
import { FlatList, StyleSheet, View } from 'react-native';

import { getMovies } from '../api';
import MovieCard from '../components/MovieCard';
import { EmptyView, ErrorView, LoadingView } from '../components/StateView';
import { colors } from '../theme';

export default function ListScreen({ navigation, route }) {
  const { title = 'عناوین', params = {} } = route.params || {};
  const [items, setItems] = useState([]);
  const [page, setPage] = useState(1);
  const [pages, setPages] = useState(0);
  const [loading, setLoading] = useState(true);
  const [loadingMore, setLoadingMore] = useState(false);
  const [error, setError] = useState('');

  const load = useCallback(
    async (nextPage, append) => {
      if (append) {
        setLoadingMore(true);
      } else {
        setLoading(true);
        setError('');
      }
      try {
        const data = await getMovies({ per_page: 18, ...params, page: nextPage });
        const nextItems = (data && data.items) || [];
        setItems((prev) => (append ? prev.concat(nextItems) : nextItems));
        setPages((data && data.pages) || 0);
        setPage(nextPage);
      } catch (err) {
        setError((err && err.message) || 'دریافت فهرست انجام نشد.');
        if (!append) {
          setItems([]);
        }
      } finally {
        setLoading(false);
        setLoadingMore(false);
      }
    },
    [params]
  );

  useEffect(() => {
    if (title) {
      navigation.setOptions({ title });
    }
    load(1, false);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [params.genre, params.type, params.orderby, params.search]);

  if (loading && !items.length) {
    return <LoadingView />;
  }

  if (error && !items.length) {
    return <ErrorView message={error} onRetry={() => load(1, false)} />;
  }

  if (!items.length) {
    return <EmptyView title="موردی برای نمایش نیست" />;
  }

  return (
    <FlatList
      style={styles.screen}
      data={items}
      keyExtractor={(item) => String(item.id)}
      numColumns={2}
      columnWrapperStyle={styles.row}
      contentContainerStyle={styles.content}
      renderItem={({ item }) => (
        <MovieCard
          item={item}
          style={styles.card}
          onPress={(selected) => navigation.navigate('Details', { id: selected.id, item: selected })}
        />
      )}
      onEndReachedThreshold={0.5}
      onEndReached={() => {
        if (!loading && !loadingMore && page < pages) {
          load(page + 1, true);
        }
      }}
      ListFooterComponent={loadingMore ? <LoadingView label="در حال بارگذاری بیشتر…" /> : null}
    />
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: colors.bg,
  },
  content: {
    paddingHorizontal: 16,
    paddingTop: 14,
    paddingBottom: 30,
  },
  row: {
    gap: 12,
  },
  card: {
    flex: 1,
    marginEnd: 0,
    marginBottom: 16,
  },
});
