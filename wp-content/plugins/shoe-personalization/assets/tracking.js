(() => {
  const key = 'sp_visitor_id';
  const sessionKey = 'sp_session_id';
  const consentKey = 'sp_tracking_consent';
  const uuid = () => window.crypto?.randomUUID?.() || `${Date.now()}-${Math.random()}`;
  const get = (name, persistent = true) => {
    const store = persistent ? window.localStorage : window.sessionStorage;
    let value = store.getItem(name);
    if (!value) { value = uuid(); store.setItem(name, value); }
    return value;
  };
  const hasConsent = () => window.localStorage.getItem(consentKey) === 'granted';
  const track = (type, productId = 0, searchTerm = '') => {
    if (!hasConsent() || !window.shoePersonalization) return;
    navigator.sendBeacon?.(shoePersonalization.endpoint, new Blob([JSON.stringify({
      type, product_id: productId, search_term: searchTerm,
      visitor_id: get(key), session_id: get(sessionKey, false), consented: true
    })], { type: 'application/json' })) || fetch(shoePersonalization.endpoint, {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, keepalive: true,
      body: JSON.stringify({ type, product_id: productId, search_term: searchTerm, visitor_id: get(key), session_id: get(sessionKey, false), consented: true })
    });
  };
  window.shoePersonalizationTrack = track;
  document.addEventListener('DOMContentLoaded', () => {
    if (shoePersonalization.productId) track('product_view', shoePersonalization.productId);
    if (shoePersonalization.searchTerm) track('search', 0, shoePersonalization.searchTerm);
    document.body.addEventListener('click', (event) => {
      const item = event.target.closest('[data-sp-recommendation-id]');
      if (item) track('recommendation_click', item.dataset.spRecommendationId);
    });
    window.jQuery?.(document.body).on('added_to_cart', (_, fragments, hash, button) => track('add_to_cart', Number(button?.data('product_id')) || 0));
  });
})();
