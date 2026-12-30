const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const componentPath = path.resolve(
    __dirname,
    '../../resources/views/components/confirmation-modal.blade.php'
);
const componentSource = fs.readFileSync(componentPath, 'utf8');
const scriptMatch = componentSource.match(/<script\b[^>]*>([\s\S]*?)<\/script>/i);

assert.ok(scriptMatch, 'The Blade component should contain an inline script.');

const componentScript = scriptMatch[1];

function createHarness() {
    const listeners = {};
    const modalElement = {
        id: 'confirmationModal',
        addEventListener(eventName, handler) {
            if (!listeners[eventName]) {
                listeners[eventName] = [];
            }
            listeners[eventName].push(handler);
        },
        dispatchEvent(eventName) {
            for (const handler of listeners[eventName] || []) {
                handler();
            }
        },
        listenerCount(eventName) {
            return (listeners[eventName] || []).length;
        },
    };
    const messageElement = { textContent: '' };
    const confirmButton = {
        disabled: false,
        onclick: null,
        click() {
            if (this.disabled) {
                return;
            }
            if (typeof this.onclick === 'function') {
                this.onclick();
            }
        },
    };
    const elements = {
        confirmationModal: modalElement,
        confirmationMessage: messageElement,
        confirmActionButton: confirmButton,
    };
    const modal = {
        showCalls: 0,
        hideCalls: 0,
        show() {
            this.showCalls += 1;
        },
        hide() {
            this.hideCalls += 1;
        },
    };
    const context = {
        document: {
            getElementById(id) {
                return elements[id] || null;
            },
        },
        bootstrap: {
            Modal: {
                getOrCreateInstance(element) {
                    assert.strictEqual(element, modalElement);

                    return modal;
                },
            },
        },
    };

    vm.runInNewContext(componentScript, context, {
        filename: 'confirmation-modal.blade.php',
    });

    return { context, elements, modal };
}

test('exposes showConfirmation', () => {
    const { context } = createHarness();

    assert.equal(typeof context.showConfirmation, 'function');
});

test('shows the modal when showConfirmation is called', () => {
    const { context, modal } = createHarness();

    context.showConfirmation('Lanjutkan?', () => {});

    assert.equal(modal.showCalls, 1);
});

test('updates the modal message', () => {
    const { context, elements } = createHarness();

    context.showConfirmation('Pesan terbaru', () => {});

    assert.equal(elements.confirmationMessage.textContent, 'Pesan terbaru');
});

test('runs the callback when the confirmation button handler is called', () => {
    const { context, elements, modal } = createHarness();
    let callbackCalls = 0;

    context.showConfirmation('Konfirmasi?', () => {
        callbackCalls += 1;
    });
    elements.confirmActionButton.onclick();

    assert.equal(modal.hideCalls, 1);
    assert.equal(callbackCalls, 1);
});

test('cancel and close buttons use dismiss markup without callback handlers', () => {
    const dismissButtons = [...componentSource.matchAll(
        /<button\b[^>]*data-bs-dismiss="modal"[^>]*>[\s\S]*?<\/button>/gi
    )].map((match) => match[0]);
    const closeMarkup = dismissButtons.find((button) => /aria-label="Tutup"/i.test(button));
    const cancelMarkup = dismissButtons.find((button) => /\bBatal\b/i.test(button));
    const { context, elements } = createHarness();
    let callbackCalls = 0;
    const createButtonMock = (markup) => ({
        markup,
        onclick: null,
        click() {
            if (typeof this.onclick === 'function') {
                this.onclick();
            }
        },
    });

    context.showConfirmation('Konfirmasi?', () => {
        callbackCalls += 1;
    });

    assert.ok(closeMarkup, 'The close button should dismiss the modal.');
    assert.ok(cancelMarkup, 'The cancel button should dismiss the modal.');
    assert.doesNotMatch(closeMarkup, /onclick=/i);
    assert.doesNotMatch(cancelMarkup, /onclick=/i);
    assert.equal(typeof elements.confirmActionButton.onclick, 'function');

    createButtonMock(closeMarkup).click();
    createButtonMock(cancelMarkup).click();

    assert.equal(callbackCalls, 0);
});

test('repeated calls use the latest message and callback', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let latestCallbackCalls = 0;

    context.showConfirmation('Pesan lama', () => {
        firstCallbackCalls += 1;
    });
    context.showConfirmation('Pesan terbaru', () => {
        latestCallbackCalls += 1;
    });
    elements.confirmActionButton.onclick();

    assert.equal(modal.showCalls, 2);
    assert.equal(elements.confirmationMessage.textContent, 'Pesan terbaru');
    assert.equal(firstCallbackCalls, 0);
    assert.equal(latestCallbackCalls, 1);
});

test('uses textContent so HTML messages remain text', () => {
    const { context, elements } = createHarness();
    const message = '<strong>Pesan biasa</strong>';

    context.showConfirmation(message, () => {});

    assert.equal(elements.confirmationMessage.textContent, message);
    assert.match(componentScript, /messageElement\.textContent\s*=\s*message/);
    assert.doesNotMatch(componentScript, /messageElement\.innerHTML/);
});

test('repeated confirmation handler calls only execute callback once', () => {
    const { context, elements, modal } = createHarness();
    let callbackCalls = 0;

    context.showConfirmation('Konfirmasi?', () => {
        callbackCalls += 1;
    });

    const confirmHandler = elements.confirmActionButton.onclick;
    confirmHandler();
    confirmHandler();

    assert.equal(modal.hideCalls, 1);
    assert.equal(callbackCalls, 1);
    assert.equal(elements.confirmActionButton.disabled, true);
    assert.equal(elements.confirmActionButton.onclick, null);
});

test('rapid repeated button clicks only execute callback once and disable button', () => {
    const { context, elements, modal } = createHarness();
    let callbackCalls = 0;

    context.showConfirmation('Hapus item?', () => {
        callbackCalls += 1;
    });

    elements.confirmActionButton.click();
    elements.confirmActionButton.click();
    elements.confirmActionButton.click();

    assert.equal(modal.hideCalls, 1);
    assert.equal(callbackCalls, 1);
    assert.equal(elements.confirmActionButton.disabled, true);
    assert.equal(elements.confirmActionButton.onclick, null);
});

test('modal can be reused after hidden event following completion', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let secondCallbackCalls = 0;

    context.showConfirmation('Konfirmasi pertama', () => {
        firstCallbackCalls += 1;
    });
    elements.confirmActionButton.click();
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');

    assert.equal(elements.confirmActionButton.disabled, false);
    assert.equal(elements.confirmActionButton.onclick, null);

    context.showConfirmation('Konfirmasi kedua', () => {
        secondCallbackCalls += 1;
    });
    assert.equal(elements.confirmationModal.listenerCount('hidden.bs.modal'), 1);
    assert.equal(elements.confirmationMessage.textContent, 'Konfirmasi kedua');
    assert.equal(elements.confirmActionButton.disabled, false);

    elements.confirmActionButton.click();

    assert.equal(modal.showCalls, 2);
    assert.equal(modal.hideCalls, 2);
    assert.equal(firstCallbackCalls, 1);
    assert.equal(secondCallbackCalls, 1);
});

test('closing modal without confirming prevents stale callback execution and allows reuse', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let secondCallbackCalls = 0;

    context.showConfirmation('Aksi dibatalkan', () => {
        firstCallbackCalls += 1;
    });

    const staleHandler = elements.confirmActionButton.onclick;
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    staleHandler();

    assert.equal(firstCallbackCalls, 0);
    assert.equal(modal.hideCalls, 0);
    assert.equal(elements.confirmActionButton.disabled, false);
    assert.equal(elements.confirmActionButton.onclick, null);

    context.showConfirmation('Aksi berikutnya', () => {
        secondCallbackCalls += 1;
    });
    elements.confirmActionButton.click();

    assert.equal(firstCallbackCalls, 0);
    assert.equal(secondCallbackCalls, 1);
    assert.equal(modal.hideCalls, 1);
});

test('stale handler from replaced confirmation does not run callback', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let secondCallbackCalls = 0;

    context.showConfirmation('Pesan lama', () => {
        firstCallbackCalls += 1;
    });
    const staleHandler = elements.confirmActionButton.onclick;

    context.showConfirmation('Pesan baru', () => {
        secondCallbackCalls += 1;
    });
    staleHandler();

    assert.equal(firstCallbackCalls, 0);
    assert.equal(secondCallbackCalls, 0);
    assert.equal(modal.hideCalls, 0);
    assert.equal(elements.confirmActionButton.disabled, false);

    elements.confirmActionButton.click();

    assert.equal(firstCallbackCalls, 0);
    assert.equal(secondCallbackCalls, 1);
    assert.equal(modal.hideCalls, 1);
});

test('delayed hidden.bs.modal from old session does not clear queued new session', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let secondCallbackCalls = 0;

    context.showConfirmation('Sesi pertama', () => {
        firstCallbackCalls += 1;
    });
    const staleFirstHandler = elements.confirmActionButton.onclick;

    // Start closing first session by confirming.
    elements.confirmActionButton.click();
    assert.equal(firstCallbackCalls, 1);
    assert.equal(modal.showCalls, 1);
    assert.equal(modal.hideCalls, 1);

    // Request second session before hidden.bs.modal from first session fires.
    context.showConfirmation('Sesi kedua', () => {
        secondCallbackCalls += 1;
    });
    assert.equal(modal.showCalls, 1);
    assert.equal(elements.confirmationMessage.textContent, 'Sesi pertama');

    // Old hidden.bs.modal finishes: clears old session and opens queued second session.
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(modal.showCalls, 2);
    assert.equal(elements.confirmationMessage.textContent, 'Sesi kedua');
    assert.equal(elements.confirmActionButton.disabled, false);

    // Stale handler from session 1 must never execute again.
    staleFirstHandler();
    assert.equal(firstCallbackCalls, 1);
    assert.equal(secondCallbackCalls, 0);

    // Confirming session 2 runs its callback once even on rapid clicks.
    elements.confirmActionButton.click();
    elements.confirmActionButton.click();
    assert.equal(firstCallbackCalls, 1);
    assert.equal(secondCallbackCalls, 1);
    assert.equal(modal.hideCalls, 2);
    assert.equal(elements.confirmActionButton.disabled, true);
    assert.equal(elements.confirmActionButton.onclick, null);

    // After session 2 finishes closing, button is enabled again for reuse.
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);
    assert.equal(elements.confirmActionButton.onclick, null);
});

test('first session callback calling showConfirmation queues second session safely', () => {
    const { context, elements, modal } = createHarness();
    let firstCallbackCalls = 0;
    let secondCallbackCalls = 0;

    context.showConfirmation('Konfirmasi hapus', () => {
        firstCallbackCalls += 1;
        context.showConfirmation('Konfirmasi lanjutan', () => {
            secondCallbackCalls += 1;
        });
    });

    elements.confirmActionButton.click();
    assert.equal(firstCallbackCalls, 1);
    assert.equal(secondCallbackCalls, 0);
    assert.equal(modal.showCalls, 1);
    assert.equal(modal.hideCalls, 1);

    // Once first session completes hiding, second session is presented.
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(modal.showCalls, 2);
    assert.equal(elements.confirmationMessage.textContent, 'Konfirmasi lanjutan');
    assert.equal(elements.confirmActionButton.disabled, false);

    elements.confirmActionButton.click();
    assert.equal(firstCallbackCalls, 1);
    assert.equal(secondCallbackCalls, 1);
    assert.equal(modal.hideCalls, 2);

    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);
});

test('calling showConfirmation while hide animation is in progress queues until hidden', () => {
    const { context, elements, modal } = createHarness();
    let cancelledCallbackCalls = 0;
    let queuedReplacedCalls = 0;
    let latestQueuedCalls = 0;

    context.showConfirmation('Sesi yang dibatalkan', () => {
        cancelledCallbackCalls += 1;
    });
    const staleCancelledHandler = elements.confirmActionButton.onclick;

    // Simulate dismiss/cancel animation start (hide.bs.modal before hidden.bs.modal).
    elements.confirmationModal.dispatchEvent('hide.bs.modal');

    context.showConfirmation('Antrean lama', () => {
        queuedReplacedCalls += 1;
    });
    context.showConfirmation('Antrean terbaru', () => {
        latestQueuedCalls += 1;
    });

    assert.equal(modal.showCalls, 1);
    assert.equal(elements.confirmationMessage.textContent, 'Sesi yang dibatalkan');

    // Animation ends: cancelled session is cleaned up, latest queued session opens.
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmationModal.listenerCount('hide.bs.modal'), 1);
    assert.equal(elements.confirmationModal.listenerCount('hidden.bs.modal'), 1);
    assert.equal(modal.showCalls, 2);
    assert.equal(elements.confirmationMessage.textContent, 'Antrean terbaru');
    assert.equal(elements.confirmActionButton.disabled, false);

    staleCancelledHandler();
    assert.equal(cancelledCallbackCalls, 0);
    assert.equal(queuedReplacedCalls, 0);
    assert.equal(latestQueuedCalls, 0);

    elements.confirmActionButton.click();
    assert.equal(cancelledCallbackCalls, 0);
    assert.equal(queuedReplacedCalls, 0);
    assert.equal(latestQueuedCalls, 1);
    assert.equal(modal.hideCalls, 1);
});

test('handles null and undefined callbacks without throwing', () => {
    const { context, elements, modal } = createHarness();

    assert.doesNotThrow(() => {
        context.showConfirmation('Tanpa callback (null)', null);
        elements.confirmActionButton.click();
    });
    assert.equal(modal.hideCalls, 1);
    assert.equal(elements.confirmActionButton.disabled, true);
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);

    assert.doesNotThrow(() => {
        context.showConfirmation('Tanpa callback (undefined)', undefined);
        elements.confirmActionButton.click();
    });
    assert.equal(modal.hideCalls, 2);
    assert.equal(elements.confirmActionButton.disabled, true);
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);
});

test('callback throwing an exception does not break modal lifecycle or reuse', () => {
    const { context, elements, modal } = createHarness();
    let failingCallbackCalls = 0;
    let nextCallbackCalls = 0;

    context.showConfirmation('Aksi bermasalah', () => {
        failingCallbackCalls += 1;
        throw new Error('Gagal memproses aksi');
    });

    assert.throws(() => {
        elements.confirmActionButton.click();
    }, /Gagal memproses aksi/);

    // State was already locked and hide() already invoked before throwing.
    assert.equal(failingCallbackCalls, 1);
    assert.equal(modal.hideCalls, 1);
    assert.equal(elements.confirmActionButton.disabled, true);
    assert.equal(elements.confirmActionButton.onclick, null);

    // Extra click while still closing must not re-run the failing callback.
    elements.confirmActionButton.click();
    assert.equal(failingCallbackCalls, 1);

    // Hidden event restores button state and allows a new session to succeed.
    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);

    context.showConfirmation('Aksi berikutnya', () => {
        nextCallbackCalls += 1;
    });
    elements.confirmActionButton.click();

    assert.equal(failingCallbackCalls, 1);
    assert.equal(nextCallbackCalls, 1);
    assert.equal(modal.showCalls, 2);
    assert.equal(modal.hideCalls, 2);

    elements.confirmationModal.dispatchEvent('hidden.bs.modal');
    assert.equal(elements.confirmActionButton.disabled, false);
});
