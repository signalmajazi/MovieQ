import React, { useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  KeyboardAvoidingView,
  Platform,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';

import {
  clearAuth,
  getApiBase,
  getAuth,
  health,
  loadSettings,
  normalizeBase,
  saveSettings,
} from '../api';
import { colors, radius } from '../theme';
import { useWatchlist } from '../watchlist';

export default function SettingsScreen() {
  const [base, setBase] = useState(getApiBase());
  const [username, setUsername] = useState('');
  const [appPassword, setAppPassword] = useState('');
  const [testing, setTesting] = useState(false);
  const [testResult, setTestResult] = useState(null);
  const [saving, setSaving] = useState(false);
  const { refresh } = useWatchlist();

  useEffect(() => {
    loadSettings().then((settings) => {
      setBase(settings.apiBase);
      if (settings.auth) {
        setUsername(settings.auth.username || '');
        setAppPassword(settings.auth.appPassword || '');
      }
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const onTest = async () => {
    const saved = await saveSettings({ base, username, appPassword });
    setBase(saved.apiBase);
    setTestResult(null);
    setTesting(true);
    try {
      const data = await health();
      setTestResult({ ok: true, text: 'اتصال برقرار شد: ' + ((data && data.site) || 'سایت') });
      if (saved.auth) {
        refresh();
      }
    } catch (error) {
      setTestResult({ ok: false, text: (error && error.message) || 'اتصال برقرار نشد.' });
    } finally {
      setTesting(false);
    }
  };

  const onSave = async () => {
    setSaving(true);
    try {
      const saved = await saveSettings({ base, username, appPassword });
      setBase(saved.apiBase);
      await refresh();
      Alert.alert('ذخیره شد', 'تنظیمات اتصال و حساب ذخیره شد.');
    } catch (error) {
      Alert.alert('خطا', 'ذخیره تنظیمات انجام نشد.');
    } finally {
      setSaving(false);
    }
  };

  const onLogout = async () => {
    await clearAuth();
    setUsername('');
    setAppPassword('');
    setTestResult(null);
    Alert.alert('حساب خارج شد', 'اطلاعات حساب از دستگاه حذف شد. لیست محلی حفظ می‌شود.');
  };

  return (
    <KeyboardAvoidingView
      style={styles.screen}
      behavior={Platform.OS === 'ios' ? 'padding' : undefined}
    >
      <ScrollView contentContainerStyle={styles.content} keyboardShouldPersistTaps="handled">
        <Text style={styles.label}>آدرس سایت</Text>
        <TextInput
          value={base}
          onChangeText={setBase}
          placeholder="https://example.com"
          placeholderTextColor={colors.muted}
          style={styles.input}
          autoCapitalize="none"
          autoCorrect={false}
          keyboardType="url"
          textAlign="left"
        />
        <Text style={styles.hint}>
          آدرس ریشهٔ سایت وردپرسی کافی است؛ مسیر /wp-json/namafilm/v1/ به‌صورت خودکار کامل می‌شود.
        </Text>

        <View style={styles.divider} />
        <Text style={styles.section}>حساب کاربری (برای همگام‌سازی لیست من)</Text>
        <Text style={styles.label}>نام کاربری وردپرس</Text>
        <TextInput
          value={username}
          onChangeText={setUsername}
          placeholder="username"
          placeholderTextColor={colors.muted}
          style={styles.input}
          autoCapitalize="none"
          autoCorrect={false}
          textAlign="left"
        />
        <Text style={styles.label}>رمز اپلیکیشن (Application Password)</Text>
        <TextInput
          value={appPassword}
          onChangeText={setAppPassword}
          placeholder="xxxx xxxx xxxx xxxx"
          placeholderTextColor={colors.muted}
          style={styles.input}
          autoCapitalize="none"
          autoCorrect={false}
          secureTextEntry
          textAlign="left"
        />
        <Text style={styles.hint}>
          از پیشخوان وردپرس: کاربران ← پروفایل ← «رمزهای اپلیکیشن» یک رمز جدید بسازید و همین‌جا
          وارد کنید. فقط روی HTTPS از این گزینه استفاده کنید.
        </Text>

        <Pressable style={styles.primary} onPress={onTest} disabled={testing || saving}>
          {testing ? (
            <ActivityIndicator color={colors.accentText} />
          ) : (
            <Text style={styles.primaryText}>ذخیره و تست اتصال</Text>
          )}
        </Pressable>

        {testResult ? (
          <View style={[styles.result, testResult.ok ? styles.resultOk : styles.resultBad]}>
            <Text style={[styles.resultText, testResult.ok ? styles.resultTextOk : styles.resultTextBad]}>
              {testResult.text}
            </Text>
          </View>
        ) : null}

        <Pressable style={styles.ghost} onPress={onSave} disabled={saving || testing}>
          <Text style={styles.ghostText}>{saving ? 'در حال ذخیره…' : 'ذخیره تنظیمات'}</Text>
        </Pressable>

        {username || appPassword ? (
          <Pressable style={styles.danger} onPress={onLogout}>
            <Text style={styles.dangerText}>خروج از حساب و حذف رمز از دستگاه</Text>
          </Pressable>
        ) : null}

        <View style={styles.divider} />
        <Text style={styles.aboutTitle}>نمافیلم</Text>
        <Text style={styles.aboutText}>
          نسخهٔ ۱٫۰٫۰ · اپلیکیشن رسمی قالب نمافیلم برای مرور فیلم‌ها و سریال‌ها، جست‌وجو، پخش و
          لیست علاقه‌مندی‌ها. همهٔ داده‌ها از REST API اختصاصی قالب روی سایت خودتان خوانده می‌شود.
        </Text>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: colors.bg,
  },
  content: {
    padding: 18,
    paddingBottom: 40,
  },
  label: {
    color: colors.muted,
    fontSize: 12,
    marginTop: 12,
    marginBottom: 6,
    textAlign: 'right',
  },
  input: {
    backgroundColor: colors.surface,
    borderWidth: 1,
    borderColor: colors.borderStrong,
    borderRadius: radius.md,
    paddingHorizontal: 12,
    paddingVertical: 11,
    color: colors.text,
    fontSize: 14,
  },
  hint: {
    color: colors.muted,
    fontSize: 11,
    lineHeight: 19,
    marginTop: 6,
    textAlign: 'right',
  },
  divider: {
    height: 1,
    backgroundColor: colors.border,
    marginVertical: 20,
  },
  section: {
    color: colors.text,
    fontSize: 15,
    fontWeight: '700',
    textAlign: 'right',
  },
  primary: {
    marginTop: 20,
    backgroundColor: colors.accent,
    borderRadius: radius.lg,
    paddingVertical: 12,
    alignItems: 'center',
  },
  primaryText: {
    color: colors.accentText,
    fontWeight: '800',
    fontSize: 14,
  },
  result: {
    marginTop: 12,
    padding: 10,
    borderRadius: radius.sm,
    borderWidth: 1,
  },
  resultOk: {
    backgroundColor: 'rgba(61,220,151,0.12)',
    borderColor: 'rgba(61,220,151,0.4)',
  },
  resultBad: {
    backgroundColor: 'rgba(255,93,108,0.12)',
    borderColor: 'rgba(255,93,108,0.4)',
  },
  resultText: {
    fontSize: 12,
    textAlign: 'center',
    lineHeight: 20,
  },
  resultTextOk: {
    color: colors.success,
  },
  resultTextBad: {
    color: colors.danger,
  },
  ghost: {
    marginTop: 12,
    backgroundColor: colors.surface2,
    borderRadius: radius.lg,
    paddingVertical: 12,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: colors.borderStrong,
  },
  ghostText: {
    color: colors.text,
    fontSize: 13,
    fontWeight: '700',
  },
  danger: {
    marginTop: 14,
    alignItems: 'center',
    paddingVertical: 8,
  },
  dangerText: {
    color: colors.danger,
    fontSize: 12,
  },
  aboutTitle: {
    color: colors.text,
    fontSize: 15,
    fontWeight: '800',
    textAlign: 'right',
    marginBottom: 6,
  },
  aboutText: {
    color: colors.muted,
    fontSize: 12,
    lineHeight: 22,
    textAlign: 'right',
  },
});
