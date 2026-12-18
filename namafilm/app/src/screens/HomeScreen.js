import React, { useCallback, useEffect, useState } from 'react';
import {
  FlatList,
  Image,
  ImageBackground,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';

import { getGenres, getMovies, health } from '../api';
import MovieCard from '../components/MovieCard';
import SectionHeader from '../components/SectionHeader';
import { ErrorView, LoadingView } from '../components/StateView';
import { colors, radius } from '../theme';

function Row({ title, data, onPressItem, onMore }) {
  if (!data || !data.length) {
    return null;
  }
  return (
    <View>
      <SectionHeader title={title} actionLabel={onMore ? 'همه' : null} onAction={onMore} />
      <FlatList
        horizontal
        inverted
        data={data}
        keyExtractor={(item) => String(item.id)}
        renderItem={({ item }) => <MovieCard item={item} onPress={onPressItem} />}
        showsHorizontalScrollIndicator={false}
        contentContainerStyle={styles.rowContent}
      />
    </View>
  );
}

export default function HomeScreen({ navigation }) {
  const [state, setState] = useState({
    loading: true,
    refreshing: false,
    error: '',
    latest: [],
    movies: [],
    series: [],
    top: [],
    genres: [],
    site: '',
  });

  const load = useCallback(async (isRefresh = false) => {
    setState((prev) => ({
      ...prev,
      loading: !isRefresh && !prev.latest.length,
      refreshing: isRefresh,
      error: '',
    }));
    try {
      const [healthData, genres, latest, movies, series, top] = await Promise.all([
        health().catch(() => null),
        getGenres().catch(() => []),
        getMovies({ per_page: 12 }),
        getMovies({ type: 'movie', per_page: 12 }),
        getMovies({ type: 'series', per_page: 12 }),
        getMovies({ orderby: 'rating', per_page: 12 }),
      ]);
      setState({
        loading: false,
        refreshing: false,
        error: '',
        site: (healthData && healthData.site) || '',
        genres: genres || [],
        latest: (latest && latest.items) || [],
        movies: (movies && movies.items) || [],
        series: (series && series.items) || [],
        top: (top && top.items) || [],
      });
    } catch (error) {
      setState((prev) => ({
        ...prev,
        loading: false,
        refreshing: false,
        error: (error && error.message) || 'خطا در دریافت اطلاعات',
      }));
    }
  }, []);

  useEffect(() => {
    load(false);
  }, [load]);

  useEffect(() => {
    const unsubscribe = navigation.addListener('focus', () => {
      if (!state.loading && state.error) {
        load(false);
      }
    });
    return unsubscribe;
  }, [navigation, load, state.loading, state.error]);

  const openItem = useCallback(
    (item) => navigation.navigate('Details', { id: item.id, item }),
    [navigation]
  );

  const openList = useCallback(
    (title, params) => navigation.navigate('List', { title, params }),
    [navigation]
  );

  if (state.loading) {
    return <LoadingView label="در حال آماده‌سازی نمافیلم…" />;
  }

  if (state.error && !state.latest.length) {
    return <ErrorView message={state.error} onRetry={() => load(false)} />;
  }

  const hero = state.latest[0];

  return (
    <ScrollView
      style={styles.screen}
      contentContainerStyle={styles.content}
      refreshControl={
        <RefreshControl
          refreshing={state.refreshing}
          onRefresh={() => load(true)}
          tintColor={colors.accent}
        />
      }
    >
      {hero ? (
        <Pressable style={styles.hero} onPress={() => openItem(hero)}>
          <ImageBackground
            source={hero.backdrop || hero.poster ? { uri: hero.backdrop || hero.poster } : undefined}
            style={styles.heroImage}
            imageStyle={styles.heroImageStyle}
          >
            <View style={styles.heroShade} />
            <View style={styles.heroBody}>
              <Text style={styles.heroKicker}>{hero.type_label || 'جدید'}</Text>
              <Text style={styles.heroTitle} numberOfLines={2}>
                {hero.title}
              </Text>
              <Text style={styles.heroMeta} numberOfLines={1}>
                {[hero.year, hero.imdb_rating ? '★ ' + Number(hero.imdb_rating).toFixed(1) : '', hero.status]
                  .filter(Boolean)
                  .join('  ·  ')}
              </Text>
              {hero.excerpt ? (
                <Text style={styles.heroExcerpt} numberOfLines={2}>
                  {hero.excerpt}
                </Text>
              ) : null}
              <View style={styles.heroBtn}>
                <Text style={styles.heroBtnText}>مشاهده و پخش</Text>
              </View>
            </View>
          </ImageBackground>
        </Pressable>
      ) : null}

      {state.genres.length ? (
        <View>
          <SectionHeader title="ژانرها" />
          <ScrollView
            horizontal
            inverted
            showsHorizontalScrollIndicator={false}
            contentContainerStyle={styles.genres}
          >
            {state.genres.map((genre) => (
              <Pressable
                key={String(genre.id || genre.slug)}
                style={styles.genreChip}
                onPress={() => openList('ژانر ' + genre.name, { genre: genre.slug })}
              >
                <Text style={styles.genreText}>{genre.name}</Text>
              </Pressable>
            ))}
          </ScrollView>
        </View>
      ) : null}

      <Row
        title="تازه‌ترین‌ها"
        data={state.latest}
        onPressItem={openItem}
        onMore={() => openList('تازه‌ترین‌ها', {})}
      />
      <Row
        title="فیلم‌ها"
        data={state.movies}
        onPressItem={openItem}
        onMore={() => openList('فیلم‌ها', { type: 'movie' })}
      />
      <Row
        title="سریال‌ها"
        data={state.series}
        onPressItem={openItem}
        onMore={() => openList('سریال‌ها', { type: 'series' })}
      />
      <Row
        title="برترین‌ها"
        data={state.top}
        onPressItem={openItem}
        onMore={() => openList('برترین‌ها', { orderby: 'rating' })}
      />

      {!state.latest.length ? (
        <View style={styles.empty}>
          <Text style={styles.emptyTitle}>هنوز فیلم یا سریالی منتشر نشده است.</Text>
          <Text style={styles.emptyText}>
            از پیشخوان وردپرس، بخش فیلم‌ها یا سریال‌ها، اولین عنوان را اضافه کنید.
          </Text>
        </View>
      ) : null}

      {state.site ? <Text style={styles.footer}>نمافیلم · {state.site}</Text> : null}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: colors.bg,
  },
  content: {
    paddingBottom: 36,
  },
  hero: {
    marginHorizontal: 12,
    marginTop: 8,
    borderRadius: radius.lg,
    overflow: 'hidden',
    borderWidth: 1,
    borderColor: colors.border,
    backgroundColor: colors.surface,
  },
  heroImage: {
    minHeight: 330,
    justifyContent: 'flex-end',
  },
  heroImageStyle: {
    borderRadius: radius.lg,
  },
  heroShade: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(9,11,17,0.42)',
  },
  heroBody: {
    padding: 18,
    paddingTop: 70,
    backgroundColor: 'rgba(9,11,17,0.55)',
  },
  heroKicker: {
    color: colors.accent,
    fontSize: 12,
    marginBottom: 6,
    fontWeight: '700',
  },
  heroTitle: {
    color: colors.text,
    fontSize: 24,
    fontWeight: '800',
    textAlign: 'right',
  },
  heroMeta: {
    color: colors.muted,
    fontSize: 12,
    marginTop: 6,
    textAlign: 'right',
  },
  heroExcerpt: {
    color: '#d5dae6',
    fontSize: 12,
    marginTop: 8,
    lineHeight: 20,
    textAlign: 'right',
  },
  heroBtn: {
    alignSelf: 'flex-start',
    marginTop: 12,
    backgroundColor: colors.accent,
    borderRadius: radius.lg,
    paddingHorizontal: 18,
    paddingVertical: 9,
  },
  heroBtnText: {
    color: colors.accentText,
    fontWeight: '800',
    fontSize: 13,
  },
  genres: {
    paddingHorizontal: 16,
    gap: 8,
  },
  genreChip: {
    borderRadius: 999,
    paddingHorizontal: 14,
    paddingVertical: 7,
    backgroundColor: colors.surface2,
    borderWidth: 1,
    borderColor: colors.border,
    marginStart: 8,
  },
  genreText: {
    color: colors.text,
    fontSize: 12,
  },
  rowContent: {
    paddingHorizontal: 16,
  },
  empty: {
    margin: 24,
    padding: 20,
    borderRadius: radius.md,
    backgroundColor: colors.surface,
    borderWidth: 1,
    borderColor: colors.border,
  },
  emptyTitle: {
    color: colors.text,
    fontSize: 15,
    fontWeight: '700',
    textAlign: 'center',
  },
  emptyText: {
    color: colors.muted,
    fontSize: 12,
    marginTop: 8,
    textAlign: 'center',
    lineHeight: 20,
  },
  footer: {
    color: colors.muted,
    fontSize: 11,
    textAlign: 'center',
    marginTop: 28,
  },
});
