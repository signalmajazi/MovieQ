import React from 'react';
import { FlatList, StyleSheet, Text, View } from 'react-native';

import MovieCard from '../components/MovieCard';
import { EmptyView } from '../components/StateView';
import { colors } from '../theme';
import { useWatchlist } from '../watchlist';

export default function WatchlistScreen({ navigation }) {
  const { items, ready, syncMessage } = useWatchlist();

  if (ready && !items.length) {
    return (
      <EmptyView
        title="لیست شما خالی است"
        message="با زدن قلب روی هر فیلم یا سریال، آن را اینجا ذخیره کنید. با ثبت اکانت و رمز اپلیکیشن، لیست بین اپ و سایت همگام می‌شود."
        actionLabel="رفتن به تنظیمات"
        onAction={() => navigation.navigate('Settings')}
      />
    );
  }

  return (
    <View style={styles.screen}>
      {syncMessage ? (
        <View style={styles.notice}>
          <Text style={styles.noticeText}>{syncMessage}</Text>
        </View>
      ) : null}
      <FlatList
        data={items}
        keyExtractor={(item) => String(item.id)}
        numColumns={2}
        columnWrapperStyle={styles.row}
        contentContainerStyle={styles.content}
        renderItem={({ item }) => (
          <MovieCard
            item={item}
            style={styles.card}
            onPress={(selected) =>
              navigation.navigate('Details', { id: selected.id, item: selected })
            }
          />
        )}
      />
    </View>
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
  notice: {
    marginHorizontal: 16,
    marginTop: 12,
    padding: 10,
    borderRadius: 10,
    backgroundColor: 'rgba(255,93,108,0.12)',
    borderWidth: 1,
    borderColor: 'rgba(255,93,108,0.35)',
  },
  noticeText: {
    color: '#ffb3ba',
    fontSize: 12,
    textAlign: 'center',
    lineHeight: 20,
  },
});
