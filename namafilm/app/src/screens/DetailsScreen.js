import React, { useCallback, useEffect, useMemo, useState } from 'react';
import {
  Image,
  ImageBackground,
  Linking,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';

import { getMovie } from '../api';
import { ErrorView, LoadingView } from '../components/StateView';
import { colors, radius } from '../theme';
import { useWatchlist } from '../watchlist';

function stripHtml(html) {
  return String(html || '')
    .replace(/<\/(p|div|h[1-6]|li|blockquote)>/gi, '\n')
    .replace(/<br\s*\/?>/gi, '\n')
    .replace(/<[^>]+>/g, '')
    .replace(/&nbsp;/g, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&quot;/g, '"')
    .replace(/&#0?39;/g, "'")
    .replace(/\n{3,}/g, '\n\n')
    .trim();
}

function Fact({ label, value }) {
  if (!value) {
    return null;
  }
  return (
    <View style={styles.fact}>
      <Text style={styles.factLabel}>{label}</Text>
      <Text style={styles.factValue}>{value}</Text>
    </View>
  );
}

export default function DetailsScreen({ route, navigation }) {
  const { id, item: preview } = route.params || {};
  const [state, setState] = useState({ loading: true, error: '', item: preview || null });
  const { has, toggle } = useWatchlist();

  const load = useCallback(async () => {
    setState((prev) => ({ ...prev, loading: true, error: '' }));
    try {
      const item = await getMovie(id);
      setState({ loading: false, error: '', item });
      if (item && item.title) {
        navigation.setOptions({ title: item.title });
      }
    } catch (error) {
      setState((prev) => ({
        ...prev,
        loading: false,
        error: (error && error.message) || 'اطلاعات این عنوان دریافت نشد.',
      }));
    }
  }, [id, navigation]);

  useEffect(() => {
    load();
  }, [load]);

  const item = state.item;
  const saved = item ? has(item.id) : false;

  const description = useMemo(() => stripHtml(item && item.content), [item]);

  const openEpisode = useCallback((url) => {
    if (!url) {
      return;
    }
    Linking.openURL(url).catch(() => {});
  }, []);

  if (state.loading && !item) {
    return <LoadingView />;
  }

  if (state.error && !(item && item.id)) {
    return <ErrorView message={state.error} onRetry={load} />;
  }

  if (!item) {
    return <ErrorView message="این عنوان پیدا نشد." onRetry={load} />;
  }

  const genres = item.genres || [];
  const cast = item.cast || [];
  const episodes = item.episodes || [];
  const downloads = item.download_links || [];
  const qualities = item.qualities || [];

  return (
    <ScrollView style={styles.screen} contentContainerStyle={styles.content}>
      <ImageBackground
        source={item.backdrop || item.poster ? { uri: item.backdrop || item.poster } : undefined}
        style={styles.backdrop}
      >
        <View style={styles.backdropShade} />
      </ImageBackground>

      <View style={styles.head}>
        {item.poster ? (
          <Image source={{ uri: item.poster }} style={styles.poster} resizeMode="cover" />
        ) : (
          <View style={[styles.poster, styles.posterPlaceholder]}>
            <Text style={styles.posterIcon}>▶</Text>
          </View>
        )}

        <View style={styles.headInfo}>
          <Text style={styles.type}>{item.type_label || 'فیلم'}</Text>
          <Text style={styles.title}>{item.title}</Text>
          {item.original_title ? (
            <Text style={styles.original} numberOfLines={2}>
              {item.original_title}
            </Text>
          ) : null}

          <View style={styles.chips}>
            {item.imdb_rating ? (
              <View style={[styles.chip, styles.chipRating]}>
                <Text style={styles.chipRatingText}>★ {Number(item.imdb_rating).toFixed(1)}</Text>
              </View>
            ) : null}
            {item.year ? <Text style={styles.chipPlain}>{item.year}</Text> : null}
            {qualities.length
              ? qualities.map((q) => (
                  <Text key={String(q.slug || q.id)} style={styles.chipPlain}>
                    {q.name}
                  </Text>
                ))
              : null}
          </View>

          <Pressable
            onPress={() => toggle(item)}
            style={[styles.favBtn, saved && styles.favBtnActive]}
          >
            <Text style={[styles.favText, saved && styles.favTextActive]}>
              {saved ? '♥ در لیست من' : '♡ افزودن به لیست من'}
            </Text>
          </Pressable>
        </View>
      </View>

      <View style={styles.actions}>
        {item.watch_url ? (
          <Pressable style={styles.primaryBtn} onPress={() => openEpisode(item.watch_url)}>
            <Text style={styles.primaryBtnText}>▶ پخش</Text>
          </Pressable>
        ) : null}
        {item.trailer_url ? (
          <Pressable style={styles.ghostBtn} onPress={() => openEpisode(item.trailer_url)}>
            <Text style={styles.ghostBtnText}>تریلر</Text>
          </Pressable>
        ) : null}
        {item.permalink ? (
          <Pressable style={styles.ghostBtn} onPress={() => openEpisode(item.permalink)}>
            <Text style={styles.ghostBtnText}>صفحه در سایت</Text>
          </Pressable>
        ) : null}
      </View>

      <View style={styles.block}>
        <Text style={styles.blockTitle}>درباره</Text>
        <Text style={styles.paragraph}>{description || item.excerpt || 'توضیحی ثبت نشده است.'}</Text>
      </View>

      <View style={styles.facts}>
        <Fact label="وضعیت" value={item.status} />
        <Fact label="مدت" value={item.runtime} />
        <Fact
          label="ژانرها"
          value={genres.map((g) => g.name).join('، ')}
        />
        <Fact label="بازیگران" value={cast.map((c) => c.name).join('، ')} />
        <Fact
          label="کارگردان"
          value={(item.directors || []).map((d) => d.name).join('، ')}
        />
      </View>

      {episodes.length ? (
        <View style={styles.block}>
          <Text style={styles.blockTitle}>قسمت‌ها ({episodes.length})</Text>
          {episodes.map((ep, index) => (
            <Pressable
              key={String(index) + String(ep.url)}
              style={styles.episode}
              onPress={() => openEpisode(ep.url)}
              disabled={!ep.url}
            >
              <Text style={styles.episodePlay}>▶</Text>
              <View style={styles.episodeBody}>
                <Text style={styles.episodeTitle}>{ep.title || 'قسمت ' + (index + 1)}</Text>
                {ep.meta ? <Text style={styles.episodeMeta}>{ep.meta}</Text> : null}
              </View>
            </Pressable>
          ))}
        </View>
      ) : null}

      {downloads.length ? (
        <View style={styles.block}>
          <Text style={styles.blockTitle}>دانلود</Text>
          {downloads.map((link, index) => (
            <Pressable
              key={String(index) + link.url}
              style={styles.download}
              onPress={() => openEpisode(link.url)}
            >
              <Text style={styles.downloadLabel}>{link.label || 'دانلود'}</Text>
              {link.size ? <Text style={styles.downloadSize}>{link.size}</Text> : null}
              <Text style={styles.downloadIcon}>⤓</Text>
            </Pressable>
          ))}
        </View>
      ) : null}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: colors.bg,
  },
  content: {
    paddingBottom: 40,
  },
  backdrop: {
    height: 210,
  },
  backdropShade: {
    flex: 1,
    backgroundColor: 'rgba(9,11,17,0.55)',
  },
  head: {
    flexDirection: 'row',
    paddingHorizontal: 16,
    marginTop: -70,
  },
  poster: {
    width: 118,
    height: 176,
    borderRadius: radius.md,
    backgroundColor: colors.surface2,
    borderWidth: 1,
    borderColor: colors.borderStrong,
  },
  posterPlaceholder: {
    alignItems: 'center',
    justifyContent: 'center',
  },
  posterIcon: {
    color: 'rgba(255,255,255,0.3)',
    fontSize: 28,
  },
  headInfo: {
    flex: 1,
    marginStart: 14,
    paddingTop: 58,
  },
  type: {
    color: colors.accent,
    fontSize: 11,
    fontWeight: '700',
    marginBottom: 4,
    textAlign: 'right',
  },
  title: {
    color: colors.text,
    fontSize: 20,
    fontWeight: '800',
    textAlign: 'right',
  },
  original: {
    color: colors.muted,
    fontSize: 11,
    marginTop: 3,
    textAlign: 'right',
  },
  chips: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    alignItems: 'center',
    gap: 8,
    marginTop: 10,
  },
  chip: {
    borderRadius: 8,
    paddingHorizontal: 8,
    paddingVertical: 3,
  },
  chipRating: {
    backgroundColor: 'rgba(247,183,51,0.18)',
  },
  chipRatingText: {
    color: colors.accent,
    fontSize: 11,
    fontWeight: '700',
  },
  chipPlain: {
    color: colors.muted,
    fontSize: 11,
  },
  favBtn: {
    marginTop: 12,
    alignSelf: 'flex-start',
    borderRadius: 999,
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderWidth: 1,
    borderColor: colors.borderStrong,
    backgroundColor: colors.surface,
  },
  favBtnActive: {
    backgroundColor: 'rgba(247,183,51,0.16)',
    borderColor: 'rgba(247,183,51,0.55)',
  },
  favText: {
    color: colors.text,
    fontSize: 11,
  },
  favTextActive: {
    color: colors.accent,
    fontWeight: '700',
  },
  actions: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
    paddingHorizontal: 16,
    marginTop: 18,
  },
  primaryBtn: {
    backgroundColor: colors.accent,
    borderRadius: radius.lg,
    paddingHorizontal: 22,
    paddingVertical: 10,
  },
  primaryBtnText: {
    color: colors.accentText,
    fontWeight: '800',
    fontSize: 13,
  },
  ghostBtn: {
    backgroundColor: colors.surface2,
    borderRadius: radius.lg,
    paddingHorizontal: 18,
    paddingVertical: 10,
    borderWidth: 1,
    borderColor: colors.borderStrong,
  },
  ghostBtnText: {
    color: colors.text,
    fontSize: 13,
  },
  block: {
    paddingHorizontal: 16,
    marginTop: 22,
  },
  blockTitle: {
    color: colors.text,
    fontSize: 16,
    fontWeight: '700',
    marginBottom: 10,
    textAlign: 'right',
  },
  paragraph: {
    color: '#c9d0de',
    fontSize: 13,
    lineHeight: 24,
    textAlign: 'right',
  },
  facts: {
    marginTop: 18,
    marginHorizontal: 16,
    borderRadius: radius.md,
    borderWidth: 1,
    borderColor: colors.border,
    backgroundColor: colors.surface,
    paddingHorizontal: 14,
    paddingVertical: 6,
  },
  fact: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    paddingVertical: 8,
    borderBottomWidth: StyleSheet.hairlineWidth,
    borderBottomColor: colors.border,
  },
  factLabel: {
    color: colors.muted,
    fontSize: 12,
    marginEnd: 12,
  },
  factValue: {
    color: colors.text,
    fontSize: 12,
    flex: 1,
    textAlign: 'right',
    lineHeight: 20,
  },
  episode: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.surface,
    borderRadius: radius.md,
    borderWidth: 1,
    borderColor: colors.border,
    padding: 12,
    marginBottom: 8,
  },
  episodePlay: {
    color: colors.accent,
    fontSize: 12,
    marginEnd: 10,
  },
  episodeBody: {
    flex: 1,
  },
  episodeTitle: {
    color: colors.text,
    fontSize: 13,
    textAlign: 'right',
  },
  episodeMeta: {
    color: colors.muted,
    fontSize: 11,
    marginTop: 2,
    textAlign: 'right',
  },
  download: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.surface,
    borderRadius: radius.md,
    borderWidth: 1,
    borderColor: colors.border,
    paddingHorizontal: 14,
    paddingVertical: 11,
    marginBottom: 8,
  },
  downloadLabel: {
    color: colors.text,
    fontSize: 13,
    fontWeight: '700',
  },
  downloadSize: {
    color: colors.muted,
    fontSize: 11,
    marginStart: 10,
    flex: 1,
  },
  downloadIcon: {
    color: colors.accent,
    fontSize: 16,
  },
});
