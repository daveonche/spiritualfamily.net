# Expo Data Fetching and Networking

Distilled from `expo/skills` (`plugins/expo/skills/expo-data-fetching/SKILL.md`).

## Preferences and Four-State Screens

- Avoid `axios`; prefer `expo/fetch` (or standard `fetch` with explicit `response.ok` checks and typed `ApiError`).
- Every data screen designs four states: **loading**, **error**, **empty**, and **content**:
  - **Loading ≠ empty**: handle initial loading, failure, and hydration before checking list length (in TanStack Query v5, a disabled or offline-paused query has no data without `isLoading`).
  - **Empty is designed**: use `ListEmptyComponent` on `FlatList`/`FlashList` explaining why and offering the next action.
  - **Refetches keep stale content**: render cached `data` with a nonblocking inline error + retry; use `isLoading` for first fetch, `isFetching` for background refresh, and `RefreshControl` for pull-to-refresh.
  - **Gate on hydration**: root layout renders nothing or splash until persisted auth/onboarding state loads.
- **Saves preserve work**: disable repeat submission while pending (`mutation.isPending`); retain draft and show inline error on failure; restore optimistic updates on error.

## Caching, Auth, Offline, and Env Vars

- Use **TanStack Query (React Query)** for complex apps (configured `staleTime`, `retry`, `invalidateQueries`, automatic request cancellation); SWR or custom hooks with `AbortController` for simpler needs.
- **Auth tokens**: Store tokens in `expo-secure-store` (never `AsyncStorage`) and serialize concurrent token refreshes with a shared in-flight promise.
- **Offline**: Detect connectivity with NetInfo and pair with React Query persistence for offline-first caching.
- **Environment variables**: Prefix client-safe values with `EXPO_PUBLIC_` (inlined at build time; restart dev server on `.env` change). Keep secrets non-prefixed in server-only API routes.
- **Expo Router loaders**: Route-level data loaders (`useLoaderData`) apply to web on SDK 55+; use React Query or `fetch` on native.
