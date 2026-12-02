import './bootstrap';
import 'bootstrap';
import { createApp } from 'vue';

// Komponen Vue hanya di-mount di halaman yang punya elemen targetnya,
// contoh: <div id="swipe-deck"></div> di Discover, <div id="chat-box"></div> di chat.
const mounts = {
    // '#swipe-deck': SwipeDeck,
    // '#chat-box': ChatBox,
};

for (const [selector, component] of Object.entries(mounts)) {
    const el = document.querySelector(selector);
    if (el) {
        createApp(component, { ...el.dataset }).mount(el);
    }
}
