import React from 'react';
import { ActivityIndicator, Pressable, StyleSheet, Text, View } from 'react-native';

import { colors, radius } from '../theme';

export function LoadingView({ label = 'در حال بارگذاری…' }) {
  return (
    <View style={styles.center}>
      <ActivityIndicator color={colors.accent} size="large" />
      <Text style={styles.muted}>{label}</Text>
    </View>
  );
}

export function ErrorView({ message, onRetry }) {
  return (
    <View style={styles.center}>
      <Text style={styles.icon}>!</Text>
      <Text style={styles.title}>مشکلی پیش آمد</Text>
      <Text style={styles.muted}>{message || 'خطای ناشناخته'}</Text>
      {onRetry ? (
        <Pressable style={styles.btn} onPress={onRetry}>
          <Text style={styles.btnText}>تلاش دوباره</Text>
        </Pressable>
      ) : null}
    </View>
  );
}

export function EmptyView({ title, message, actionLabel, onAction }) {
  return (
    <View style={styles.center}>
      <Text style={styles.icon}>◌</Text>
      <Text style={styles.title}>{title || 'چیزی برای نمایش نیست'}</Text>
      {message ? <Text style={styles.muted}>{message}</Text> : null}
      {actionLabel && onAction ? (
        <Pressable style={styles.btn} onPress={onAction}>
          <Text style={styles.btnText}>{actionLabel}</Text>
        </Pressable>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  center: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 48,
    paddingHorizontal: 24,
  },
  icon: {
    fontSize: 34,
    color: colors.accent,
    marginBottom: 8,
  },
  title: {
    color: colors.text,
    fontSize: 16,
    fontWeight: '700',
    marginBottom: 6,
    textAlign: 'center',
  },
  muted: {
    color: colors.muted,
    fontSize: 13,
    textAlign: 'center',
    marginTop: 8,
    lineHeight: 22,
  },
  btn: {
    marginTop: 16,
    paddingHorizontal: 20,
    paddingVertical: 10,
    borderRadius: radius.lg,
    backgroundColor: colors.accent,
  },
  btnText: {
    color: colors.accentText,
    fontWeight: '700',
    fontSize: 13,
  },
});
