import React from 'react';
import { Image, Pressable, StyleSheet, Text, View } from 'react-native';

import { colors, radius, typeLabels } from '../theme';
import { useWatchlist } from '../watchlist';

export default function MovieCard({ item, onPress, width = 132, style }) {
  const { has, toggle } = useWatchlist();
  const saved = has(item.id);

  return (
    <Pressable
      onPress={() => onPress && onPress(item)}
      style={({ pressed }) => [styles.card, { width }, style, pressed && styles.pressed]}
      accessibilityRole="button"
      accessibilityLabel={item.title}
    >
      <View style={styles.posterWrap}>
        {item.poster ? (
          <Image source={{ uri: item.poster }} style={styles.poster} resizeMode="cover" />
        ) : (
          <View style={styles.placeholder}>
            <Text style={styles.placeholderIcon}>▶</Text>
          </View>
        )}

        <View style={styles.typeBadge}>
          <Text style={styles.typeText}>{item.type_label || typeLabels[item.type] || 'فیلم'}</Text>
        </View>

        {item.imdb_rating ? (
          <View style={styles.ratingBadge}>
            <Text style={styles.ratingText}>★ {Number(item.imdb_rating).toFixed(1)}</Text>
          </View>
        ) : null}

        <Pressable
          onPress={(event) => {
            event.stopPropagation && event.stopPropagation();
            toggle(item);
          }}
          hitSlop={8}
          style={[styles.favBtn, saved && styles.favBtnActive]}
          accessibilityRole="button"
          accessibilityLabel={saved ? 'حذف از لیست من' : 'افزودن به لیست من'}
        >
          <Text style={[styles.favIcon, saved && styles.favIconActive]}>{saved ? '♥' : '♡'}</Text>
        </Pressable>
      </View>

      <Text style={styles.title} numberOfLines={1}>
        {item.title}
      </Text>
      {item.year ? <Text style={styles.meta}>{item.year}</Text> : null}
    </Pressable>
  );
}

const styles = StyleSheet.create({
  card: {
    marginEnd: 12,
  },
  pressed: {
    opacity: 0.82,
  },
  posterWrap: {
    aspectRatio: 2 / 3,
    borderRadius: radius.md,
    overflow: 'hidden',
    backgroundColor: colors.surface2,
    borderWidth: 1,
    borderColor: colors.border,
  },
  poster: {
    width: '100%',
    height: '100%',
  },
  placeholder: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
  },
  placeholderIcon: {
    color: 'rgba(255,255,255,0.3)',
    fontSize: 30,
  },
  typeBadge: {
    position: 'absolute',
    top: 8,
    start: 8,
    backgroundColor: 'rgba(9,11,17,0.78)',
    borderRadius: 999,
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderWidth: 1,
    borderColor: 'rgba(255,255,255,0.12)',
  },
  typeText: {
    color: colors.text,
    fontSize: 10,
  },
  ratingBadge: {
    position: 'absolute',
    bottom: 8,
    end: 8,
    backgroundColor: 'rgba(9,11,17,0.82)',
    borderRadius: 8,
    paddingHorizontal: 7,
    paddingVertical: 2,
  },
  ratingText: {
    color: colors.accent,
    fontSize: 11,
    fontWeight: '700',
  },
  favBtn: {
    position: 'absolute',
    top: 6,
    end: 6,
    width: 30,
    height: 30,
    borderRadius: 15,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: 'rgba(9,11,17,0.72)',
    borderWidth: 1,
    borderColor: 'rgba(255,255,255,0.14)',
  },
  favBtnActive: {
    backgroundColor: 'rgba(247,183,51,0.2)',
    borderColor: 'rgba(247,183,51,0.55)',
  },
  favIcon: {
    color: '#fff',
    fontSize: 15,
    lineHeight: 18,
  },
  favIconActive: {
    color: colors.accent,
  },
  title: {
    color: colors.text,
    fontSize: 13,
    fontWeight: '500',
    marginTop: 8,
  },
  meta: {
    color: colors.muted,
    fontSize: 11,
    marginTop: 2,
  },
});
