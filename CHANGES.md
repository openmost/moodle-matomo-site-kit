# Changes

## 1.1.0

- Hybrid tracking of Matomo, as a consent mode of the classic code: every visitor is measured under the CNIL exemption, and consent, or the acceptance of the site policy, unlocks the restricted data.
- With the server method, the requests of users who accept the site policy carry `consent=1`, for hybrid tracking.

## 1.0.2

- The opt-out page loads the form of Matomo through a JavaScript module.

## 1.0.1

- Matomo Cloud is recognised by its domain, `matomo.cloud` or `innocraft.cloud`, even when the URL starts with `http://`.
- The address of a Matomo Cloud script can be pasted as the Matomo URL when the account has a custom domain.

## 1.0.0

First version.
