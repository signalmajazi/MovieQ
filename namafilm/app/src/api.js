/**
 * API client + local settings storage for NamaFilm.
 *
 * The WordPress side is the NamaFilm theme REST API under /wp-json/namafilm/v1/.
 * Authentication for watchlist endpoints uses a WordPress Application Password
 * (Users -> Profile -> Application Passwords) sent via HTTP Basic Auth over HTTPS.
 */
import AsyncStorage from '@react-native-async-storage/async-storage';
import Constants from 'expo-constants';

const KEY_BASE = 'nf_api_base_v1';
const KEY_AUTH = 'nf_auth_v1';

const DEFAULT_BASE =
  (Constants.expoConfig && Constants.expoConfig.extra && Constants.expoConfig.extra.apiBase) ||
  'https://example.com/wp-json/namafilm/v1/';

let apiBase = DEFAULT_BASE;
let auth = null; // { username, appPassword }
let listeners = [];

function emit() {
  listeners.forEach((fn) => {
    try {
      fn();
    } catch (e) {
      /* ignore */
    }
  });
}

export function subscribeSettings(fn) {
  listeners.push(fn);
  return () => {
    listeners = listeners.filter((item) => item !== fn);
  };
}

export function normalizeBase(url) {
  let value = String(url || '').trim();
  if (!value) {
    return '';
  }
  if (!/^https?:\/\//i.test(value)) {
    value = 'https://' + value;
  }
  value = value.replace(/\/+$/, '');
  if (!/\/wp-json\/namafilm\/v1$/i.test(value)) {
    // Accept a site root or a generic /wp-json base and normalize to our namespace.
    value = value.replace(/\/wp-json$/i, '');
    value = value + '/wp-json/namafilm/v1';
  }
  return value + '/';
}

export function getApiBase() {
  return apiBase;
}

export function getAuth() {
  return auth;
}

export function isAuthConfigured() {
  return !!(auth && auth.username && auth.appPassword);
}

export async function loadSettings() {
  try {
    const [savedBase, savedAuth] = await Promise.all([
      AsyncStorage.getItem(KEY_BASE),
      AsyncStorage.getItem(KEY_AUTH),
    ]);
    if (savedBase) {
      apiBase = normalizeBase(savedBase) || DEFAULT_BASE;
    }
    if (savedAuth) {
      const parsed = JSON.parse(savedAuth);
      if (parsed && parsed.username && parsed.appPassword) {
        auth = parsed;
      }
    }
  } catch (e) {
    /* fall back to defaults */
  }
  return { apiBase, auth };
}

export async function saveSettings({ base, username, appPassword }) {
  const nextBase = normalizeBase(base);
  if (nextBase) {
    apiBase = nextBase;
    await AsyncStorage.setItem(KEY_BASE, apiBase);
  }
  if (username && appPassword) {
    auth = { username: String(username).trim(), appPassword: String(appPassword).trim() };
    await AsyncStorage.setItem(KEY_AUTH, JSON.stringify(auth));
  } else {
    auth = null;
    await AsyncStorage.removeItem(KEY_AUTH);
  }
  emit();
  return { apiBase, auth };
}

export async function clearAuth() {
  auth = null;
  await AsyncStorage.removeItem(KEY_AUTH);
  emit();
}

/* ---------- Base64 (for HTTP Basic Auth) ---------- */
const B64 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/';

function utf8Bytes(str) {
  const bytes = [];
  for (let i = 0; i < str.length; i += 1) {
    let code = str.codePointAt(i);
    if (code > 0xffff) {
      i += 1; // surrogate pair consumed
    }
    if (code <= 0x7f) {
      bytes.push(code);
    } else if (code <= 0x7ff) {
      bytes.push(0xc0 | (code >> 6), 0x80 | (code & 0x3f));
    } else if (code <= 0xffff) {
      bytes.push(0xe0 | (code >> 12), 0x80 | ((code >> 6) & 0x3f), 0x80 | (code & 0x3f));
    } else {
      bytes.push(
        0xf0 | (code >> 18),
        0x80 | ((code >> 12) & 0x3f),
        0x80 | ((code >> 6) & 0x3f),
        0x80 | (code & 0x3f)
      );
    }
  }
  return bytes;
}

function base64Encode(str) {
  const bytes = utf8Bytes(str);
  let out = '';
  for (let i = 0; i < bytes.length; i += 3) {
    const b0 = bytes[i];
    const b1 = i + 1 < bytes.length ? bytes[i + 1] : 0;
    const b2 = i + 2 < bytes.length ? bytes[i + 2] : 0;
    out += B64[b0 >> 2];
    out += B64[((b0 & 3) << 4) | (b1 >> 4)];
    out += i + 1 < bytes.length ? B64[((b1 & 15) << 2) | (b2 >> 6)] : '=';
    out += i + 2 < bytes.length ? B64[b2 & 63] : '=';
  }
  return out;
}

/* ---------- Request helper ---------- */
export class ApiError extends Error {
  constructor(message, status) {
    super(message);
    this.name = 'ApiError';
    this.status = status || 0;
  }
}

async function request(path, options = {}) {
  const { method = 'GET', params, body, authRequired = false } = options;
  let url = apiBase + String(path).replace(/^\/+/, '');
  if (params) {
    const query = Object.keys(params)
      .filter((key) => params[key] !== undefined && params[key] !== null && params[key] !== '')
      .map((key) => encodeURIComponent(key) + '=' + encodeURIComponent(params[key]))
      .join('&');
    if (query) {
      url += (url.indexOf('?') === -1 ? '?' : '&') + query;
    }
  }

  const headers = { Accept: 'application/json' };
  if (body) {
    headers['Content-Type'] = 'application/json';
  }
  if (authRequired) {
    if (!isAuthConfigured()) {
      throw new ApiError('ابتدا نام کاربری و رمز اپلیکیشن را در تنظیمات وارد کنید.', 401);
    }
    headers.Authorization = 'Basic ' + base64Encode(auth.username + ':' + auth.appPassword);
  }

  const controller = new AbortController();
  const timeout = setTimeout(() => controller.abort(), 15000);

  let response;
  try {
    response = await fetch(url, {
      method,
      headers,
      body: body ? JSON.stringify(body) : undefined,
      signal: controller.signal,
    });
  } catch (error) {
    if (error && error.name === 'AbortError') {
      throw new ApiError('زمان اتصال به سرور تمام شد. اتصال اینترنت و آدرس سرور را بررسی کنید.', 0);
    }
    throw new ApiError('اتصال به سرور برقرار نشد. آدرس سرور را در تنظیمات بررسی کنید.', 0);
  } finally {
    clearTimeout(timeout);
  }

  let data = null;
  try {
    data = await response.json();
  } catch (e) {
    data = null;
  }

  if (!response.ok) {
    const message =
      (data && data.message) ||
      (response.status === 401
        ? 'نام کاربری یا رمز اپلیکیشن درست نیست.'
        : 'سرور پاسخ نامعتبر برگرداند (' + response.status + ').');
    throw new ApiError(message, response.status);
  }

  return data;
}

/* ---------- Public endpoints (read-only) ---------- */
export function health() {
  return request('health');
}

export function getMovies(params = {}) {
  return request('movies', { params }).then((data) => data || { items: [], total: 0, pages: 0 });
}

export function getMovie(id) {
  return request('movies/' + encodeURIComponent(id));
}

export function searchMovies(q, page = 1) {
  return request('search', { params: { q, page, per_page: 12 } }).then(
    (data) => data || { items: [], total: 0, pages: 0 }
  );
}

export function getGenres() {
  return request('genres').then((data) => (data && data.items) || []);
}

export function getTaxonomy(taxonomy) {
  return request('taxonomies/' + encodeURIComponent(taxonomy)).then(
    (data) => (data && data.items) || []
  );
}

/* ---------- Authenticated watchlist (server sync) ---------- */
export function getServerWatchlist() {
  return request('watchlist', { authRequired: true }).then((data) => (data && data.items) || []);
}

export function addToServerWatchlist(id) {
  return request('watchlist', {
    method: 'POST',
    authRequired: true,
    body: { id: Number(id) },
  }).then((data) => (data && data.items) || []);
}

export function removeFromServerWatchlist(id) {
  return request('watchlist', {
    method: 'DELETE',
    authRequired: true,
    params: { id: Number(id) },
  }).then((data) => (data && data.items) || []);
}
