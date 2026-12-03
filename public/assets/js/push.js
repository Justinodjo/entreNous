/* Activation des notifications push : boutons [data-push-subscribe] (site public et administration). */
(() => {
  const buttons = document.querySelectorAll('[data-push-subscribe]');
  if (!buttons.length) return;

  const supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;

  const toUint8Array = (base64) => {
    const padded = (base64 + '='.repeat((4 - (base64.length % 4)) % 4)).replace(/-/g, '+').replace(/_/g, '/');
    return Uint8Array.from(atob(padded), (c) => c.charCodeAt(0));
  };

  buttons.forEach((button) => {
    const status = button.parentElement.querySelector('[data-push-status]');
    const say = (text) => { if (status) status.textContent = text; };

    if (!supported) {
      button.hidden = true;
      say("Notifications indisponibles sur ce navigateur. Sur iPhone, ajoutez d'abord le site à l'écran d'accueil.");
      return;
    }

    button.addEventListener('click', async () => {
      button.disabled = true;
      try {
        if ((await Notification.requestPermission()) !== 'granted') {
          say('Notifications refusées dans le navigateur.');
          button.disabled = false;
          return;
        }

        const registration = await navigator.serviceWorker.register(button.dataset.swUrl);
        await navigator.serviceWorker.ready;

        let subscription = await registration.pushManager.getSubscription();
        if (!subscription) {
          subscription = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: toUint8Array(button.dataset.vapidKey),
          });
        }

        const response = await fetch(button.dataset.pushUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': button.dataset.csrf },
          body: JSON.stringify(subscription.toJSON()),
        });
        if (!response.ok) throw new Error('HTTP ' + response.status);

        button.hidden = true;
        say('Notifications activées. Merci !');
      } catch (error) {
        console.error(error);
        say("Impossible d'activer les notifications. Réessayez.");
        button.disabled = false;
      }
    });
  });
})();