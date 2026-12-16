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
    const modalElement = { id: 'confirmationModal' };
    const messageElement = { textContent: '' };
    const confirmButton = { onclick: null };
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

test('repeated confirmation handler calls reveal duplicate callback behavior', () => {
    const { context, elements, modal } = createHarness();
    let callbackCalls = 0;

    context.showConfirmation('Konfirmasi?', () => {
        callbackCalls += 1;
    });

    const confirmHandler = elements.confirmActionButton.onclick;
    confirmHandler();
    confirmHandler();

    assert.equal(modal.hideCalls, 2);
    assert.equal(callbackCalls, 2);
});
