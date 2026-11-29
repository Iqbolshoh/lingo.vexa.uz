/**
 * LingoUz by Gulomov's Academy - Interactive Audio, Animations & Mascot Features
 */

// Global Audio Context for zero-latency Sound FX
/**
 * New Latin alphabet (ö, ğ, ş, ç) for the Uzbek text scripts put on the page (owner 2026-11-29),
 * the same rule as to_new_latin() in src/i18n.php. Text is stored in standard Latin; uzShow() is
 * for display only (never for data-* values, answers or speech).
 */
const NEW_LATIN_KEEP = new Set(['chrome', 'speech', 'english', 'push', 'shop', 'teacher', 'church', 'watch', 'chat', 'check', 'match', 'search', 'flashcard', 'flashcards', 'dashboard', 'shadowing']);
function toNewLatin(text) {
    return String(text).replace(/(:[A-Za-z_]+)|([\p{L}'‘’ʻʼ`]+)/gu, (m, param, word) => {
        if (param) return m;
        if (/\p{Ll}\p{Lu}/u.test(word) || NEW_LATIN_KEEP.has(word.toLowerCase())) return word;
        return word
            .replace(/O['‘’ʻʼ`]/g, 'Ö').replace(/o['‘’ʻʼ`]/g, 'ö')
            .replace(/G['‘’ʻʼ`]/g, 'Ğ').replace(/g['‘’ʻʼ`]/g, 'ğ')
            .replace(/CH(?=\p{Lu}|$)/gu, 'Ç').replace(/SH(?=\p{Lu}|$)/gu, 'Ş')
            .replace(/Ch/g, 'Ç').replace(/ch/g, 'ç').replace(/Sh/g, 'Ş').replace(/sh/g, 'ş');
    });
}
/** New Latin back to the stored spelling (for speech and matching). */
function toStdLatin(text) {
    return String(text)
        .replace(/Ö/g, 'O‘').replace(/ö/g, 'o‘').replace(/Ğ/g, 'G‘').replace(/ğ/g, 'g‘')
        .replace(/Ş(?=\p{Lu})/gu, 'SH').replace(/Ç(?=\p{Lu})/gu, 'CH')
        .replace(/Ş/g, 'Sh').replace(/ş/g, 'sh').replace(/Ç/g, 'Ch').replace(/ç/g, 'ch');
}
const USES_NEW_LATIN = document.documentElement.lang !== 'en';
const uzShow = (text) => (USES_NEW_LATIN ? toNewLatin(text) : String(text));
window.toNewLatin = toNewLatin;
window.toStdLatin = toStdLatin;
window.uzShow = uzShow;

let audioCtx = null;
let soundEnabled = (function() {
    try {
        return localStorage.getItem('lingo_sound_muted') !== 'true';
    } catch (e) {
        return true;
    }
})();

function getAudioContext() {
    if (!audioCtx) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass) {
            audioCtx = new AudioContextClass();
        }
    }
    if (audioCtx && audioCtx.state === 'suspended') {
        audioCtx.resume();
    }
    return audioCtx;
}

// Sound Synthesizer via Web Audio API (Zero external assets, instant 100% reliable)
const SoundFX = {
    isEnabled() {
        return soundEnabled;
    },

    toggle() {
        soundEnabled = !soundEnabled;
        try {
            localStorage.setItem('lingo_sound_muted', soundEnabled ? 'false' : 'true');
        } catch (e) {}
        this.updateUi();
        if (soundEnabled) {
            this.correct();
        }
        return soundEnabled;
    },

    updateUi() {
        const btn = document.getElementById('soundToggleBtn');
        if (!btn) return;
        const iconOn = btn.querySelector('.sound-icon-on');
        const iconOff = btn.querySelector('.sound-icon-off');
        if (iconOn && iconOff) {
            iconOn.style.display = soundEnabled ? 'inline-block' : 'none';
            iconOff.style.display = soundEnabled ? 'none' : 'inline-block';
        }
        btn.classList.toggle('is-muted', !soundEnabled);
        btn.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    },

    playTone(freq, type = 'sine', duration = 0.15, delay = 0, gainLevel = 0.15) {
        if (!soundEnabled) return;
        try {
            const ctx = getAudioContext();
            if (!ctx) return;

            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = type;
            osc.frequency.setValueAtTime(freq, ctx.currentTime + delay);

            gain.gain.setValueAtTime(gainLevel, ctx.currentTime + delay);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + delay + duration);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start(ctx.currentTime + delay);
            osc.stop(ctx.currentTime + delay + duration);
        } catch (e) {
            console.log("Audio FX error:", e);
        }
    },

    // Soft UI Click
    click() {
        this.playTone(600, 'triangle', 0.05, 0, 0.1);
    },

    // Card flip swoosh / pop sound
    flip() {
        if (!soundEnabled) return;
        try {
            const ctx = getAudioContext();
            if (!ctx) return;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(580, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(220, ctx.currentTime + 0.08);
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.08);
        } catch (e) {}
    },

    // Bright, cheerful correct chime (arpeggio)
    correct() {
        // G5 (784Hz) -> C6 (1046Hz) -> E6 (1318Hz)
        this.playTone(783.99, 'sine', 0.12, 0, 0.18);
        this.playTone(1046.50, 'sine', 0.14, 0.08, 0.22);
        this.playTone(1318.51, 'sine', 0.32, 0.16, 0.25);
    },

    // Gentle 2-tone low wobble for mistakes
    wrong() {
        // Eb3 (155Hz) -> C3 (130Hz)
        this.playTone(155.56, 'triangle', 0.13, 0, 0.22);
        this.playTone(130.81, 'triangle', 0.22, 0.11, 0.20);
    },

    // Coin pickup sound
    coin() {
        this.playTone(987.77, 'sine', 0.08, 0, 0.2); // B5
        this.playTone(1318.51, 'sine', 0.25, 0.08, 0.2); // E6
    },

    // Match success chime
    match() {
        this.playTone(523.25, 'sine', 0.1, 0, 0.15); // C5
        this.playTone(659.25, 'sine', 0.1, 0.08, 0.15); // E5
        this.playTone(783.99, 'sine', 0.12, 0.16, 0.15); // G5
        this.playTone(1046.50, 'sine', 0.3, 0.24, 0.2); // C6
    },

    // Streak / power-up sound
    streak() {
        const notes = [440, 554.37, 659.25, 880];
        notes.forEach((freq, idx) => {
            this.playTone(freq, 'triangle', 0.15, idx * 0.07, 0.2);
        });
    },

    // Fanfare for quiz 80%+ / lesson / story victory
    fanfare() {
        const notes = [523.25, 659.25, 783.99, 1046.50];
        notes.forEach((freq, idx) => {
            this.playTone(freq, 'triangle', 0.22, idx * 0.11, 0.22);
        });
        setTimeout(() => {
            this.playTone(1046.50, 'square', 0.5, 0.45, 0.12);
            this.playTone(1318.51, 'sine', 0.55, 0.45, 0.2);
            this.playTone(1567.98, 'sine', 0.6, 0.45, 0.18);
        }, 100);
    },

    // Gentle encouraging tone on wrong attempt
    encourage() {
        this.playTone(440, 'sine', 0.15, 0, 0.15);
        this.playTone(392, 'sine', 0.25, 0.15, 0.15);
    }
};
window.SoundFX = SoundFX;

// Visual Animation Helpers
window.showFloatingXP = function(targetEl, text = '+10 XP') {
    try {
        const badge = document.createElement('div');
        badge.className = 'floating-xp';
        badge.innerHTML = `<span class="fx-star"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span><span>${text}</span>`;

        let x = window.innerWidth / 2;
        let y = window.innerHeight / 2;

        if (targetEl && targetEl.getBoundingClientRect) {
            const rect = targetEl.getBoundingClientRect();
            x = rect.left + rect.width / 2;
            y = rect.top + window.scrollY - 10;
        } else {
            y += window.scrollY;
        }

        badge.style.left = `${x}px`;
        badge.style.top = `${y}px`;

        document.body.appendChild(badge);

        setTimeout(() => {
            if (badge.parentNode) badge.parentNode.removeChild(badge);
        }, 1250);
    } catch (e) {
        console.warn('Floating XP error:', e);
    }
};

window.shakeElement = function(targetEl) {
    if (!targetEl) return;
    try {
        targetEl.classList.remove('shake-error');
        void targetEl.offsetWidth; // Force reflow
        targetEl.classList.add('shake-error');
        setTimeout(() => {
            targetEl.classList.remove('shake-error');
        }, 500);
    } catch (e) {}
};

/**
 * Lingo mascot API: Owl.set(el, state) switches the base state,
 * Owl.play(el, state, ms) shows a state briefly and returns to the base one.
 */
const Owl = {
    states: ['idle', 'welcome', 'thinking', 'learning', 'success', 'celebrate', 'mistake', 'encourage', 'sleeping', 'speaking'],
    apply(el, state) {
        if (!el) return;
        this.states.forEach(s => el.classList.remove('owl--' + s));
        el.classList.add('owl--' + state);
    },
    set(el, state) {
        if (!el) return;
        el.dataset.state = state;
        clearTimeout(el._owlTimer);
        this.apply(el, state);
    },
    play(el, state, ms = 1500) {
        if (!el) return;
        clearTimeout(el._owlTimer);
        this.apply(el, state);
        el._owlTimer = setTimeout(() => this.apply(el, el.dataset.state || 'idle'), ms);
    },
    /** Every owl marked data-speaker moves its beak while the utterance plays. */
    talk(utterance) {
        const owls = document.querySelectorAll('.owl[data-speaker]');
        if (!owls.length || !utterance) return;
        owls.forEach(o => { clearTimeout(o._owlTimer); this.apply(o, 'speaking'); });
        const stop = () => owls.forEach(o => this.apply(o, o.dataset.state || 'idle'));
        utterance.addEventListener('end', stop);
        utterance.addEventListener('error', stop);
        setTimeout(stop, 6000);
    },
};
window.Owl = Owl;

/**
 * Natural Uzbek Speech Synthesis Engine via Web Speech API
 * Automatically detects the best available phonetic voice model (Native Uzbek -> Turkish -> CIS Russian -> Pure Latin -> English phonetic fallback)
 * and applies phonetic text adaptation so pronunciation sounds like authentic, natural Uzbek!
 */
let uzVoiceCache = null;
let activeUtterance = null; // Fix Chrome Web Speech API garbage collection abort bug

function toUzbekCyrillic(text) {
    if (!text) return '';
    let s = text;
    s = s.replace(/ye/gi, m => m[0] === 'Y' ? 'Е' : 'е');
    s = s.replace(/yo/gi, m => m[0] === 'Y' ? 'Ё' : 'ё');
    s = s.replace(/yu/gi, m => m[0] === 'Y' ? 'Ю' : 'ю');
    s = s.replace(/ya/gi, m => m[0] === 'Y' ? 'Я' : 'я');
    s = s.replace(/sh/gi, m => m[0] === 'S' ? 'Ш' : 'ш');
    s = s.replace(/ch/gi, m => m[0] === 'C' ? 'Ч' : 'ч');
    s = s.replace(/ng/gi, m => m[0] === 'N' ? 'Нг' : 'нг');
    s = s.replace(/o['‘`ʻ’öÖ]/gi, m => (m[0] === 'O' || m[0] === 'Ö') ? 'Ў' : 'ў');
    s = s.replace(/g['‘`ʻ’ğĞ]/gi, m => (m[0] === 'G' || m[0] === 'Ğ') ? 'Ғ' : 'ғ');
    s = s.replace(/q/gi, m => m === 'Q' ? 'Қ' : 'қ');
    s = s.replace(/x/gi, m => m === 'X' ? 'Х' : 'х');
    s = s.replace(/h/gi, m => m === 'H' ? 'Ҳ' : 'ҳ');
    s = s.replace(/j/gi, m => m === 'J' ? 'Ж' : 'ж');
    const table = {
        'a': 'а', 'A': 'А', 'b': 'б', 'B': 'Б', 'd': 'д', 'D': 'Д',
        'e': 'э', 'E': 'Э', 'f': 'ф', 'F': 'Ф', 'g': 'г', 'G': 'Г',
        'i': 'и', 'I': 'И', 'k': 'к', 'K': 'К', 'l': 'л', 'L': 'Л',
        'm': 'м', 'M': 'М', 'n': 'н', 'N': 'Н', 'o': 'о', 'O': 'О',
        'p': 'п', 'P': 'П', 'r': 'р', 'R': 'Р', 's': 'с', 'S': 'С',
        't': 'т', 'T': 'Т', 'u': 'у', 'U': 'У', 'v': 'в', 'V': 'В',
        'y': 'й', 'Y': 'Й', 'z': 'з', 'Z': 'З'
    };
    return s.split('').map(c => table[c] || c).join('');
}

function toEnglishPhonetics(text) {
    if (!text) return '';
    return text
        .replace(/['‘`ʻ’]/g, '')
        .replace(/o[‘`ʻ']/gi, 'o')
        .replace(/g[‘`ʻ']/gi, 'g')
        .replace(/x/gi, 'h')
        .replace(/q/gi, 'k')
        .replace(/a/gi, 'ah')
        .replace(/u/gi, 'oo')
        .replace(/i/gi, 'ee')
        .replace(/o/gi, 'oh');
}

function detectUzbekVoice() {
    if (!('speechSynthesis' in window)) return null;
    const voices = window.speechSynthesis.getVoices() || [];
    if (!voices.length) return null;

    // 1. Native Uzbek voice if installed (Google Android, Windows, Mac)
    let v = voices.find(v => v.lang && /^uz[-_]/i.test(v.lang));
    if (!v) v = voices.find(v => v.lang && v.lang.toLowerCase().startsWith('uz'));
    if (!v) v = voices.find(v => v.name && /uzbek|o['‘`ʻ’]?zbek/i.test(v.name));
    if (v) return { voice: v, lang: v.lang || 'uz-UZ', family: 'uz' };

    // 2. Turkish voice (installed on 99% of Android, Windows, Mac, iOS devices)
    v = voices.find(v => v.lang && /^tr[-_]/i.test(v.lang));
    if (!v) v = voices.find(v => v.lang && v.lang.toLowerCase().startsWith('tr'));
    if (!v) v = voices.find(v => v.name && /turkish|türk/i.test(v.name));
    if (v) return { voice: v, lang: v.lang || 'tr-TR', family: 'tr' };

    // 3. Azerbaijani or Kazakh / Kyrgyz / Tatar
    v = voices.find(v => v.lang && /^(az|kk|ky|tt)[-_]/i.test(v.lang));
    if (v) return { voice: v, lang: v.lang, family: 'tr' };

    // 4. Russian (CIS standard, excellent pronunciation when fed Cyrillic text)
    v = voices.find(v => v.lang && /^ru[-_]/i.test(v.lang));
    if (!v) v = voices.find(v => v.lang && v.lang.toLowerCase().startsWith('ru'));
    if (!v) v = voices.find(v => v.name && /russian|русский/i.test(v.name));
    if (v) return { voice: v, lang: v.lang || 'ru-RU', family: 'ru' };

    // 5. Romance (Italian / Spanish - pure vowels)
    v = voices.find(v => v.lang && /^(it|es)[-_]/i.test(v.lang));
    if (v) return { voice: v, lang: v.lang, family: 'it' };

    // 6. Default or first available voice
    const def = voices.find(v => v.default) || voices[0];
    if (def) {
        const isEn = def.lang && def.lang.toLowerCase().startsWith('en');
        return { voice: def, lang: def.lang || 'en-US', family: isEn ? 'en' : 'default' };
    }

    return null;
}

function updateUzbekVoiceCache() {
    uzVoiceCache = detectUzbekVoice();
}

if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    updateUzbekVoiceCache();
    window.speechSynthesis.addEventListener('voiceschanged', updateUzbekVoiceCache);
    if (!uzVoiceCache) {
        setTimeout(updateUzbekVoiceCache, 300);
        setTimeout(updateUzbekVoiceCache, 1200);
    }
}

function prepareUzbekSpeech(text, family) {
    if (!text || typeof text !== 'string') return '';
    let s = text.replace(/<[^>]+>/g, '').trim();

    if (family === 'uz') {
        // Native Uzbek model handles Latin text directly
        return s;
    }

    if (family === 'ru') {
        // Russian engine: transliterate to Cyrillic for authentic Central Asian phonetics
        return toUzbekCyrillic(s);
    }

    if (family === 'tr') {
        // Turkish voice: adapt consonants and vowels to Turkish phonology
        return s
            .replace(/\bj/g, 'c').replace(/\bJ/g, 'C')
            .replace(/([aeiou])j/gi, (m, v) => v + 'c')
            .replace(/j([aeiou])/gi, (m, v) => 'c' + v)
            .replace(/sh/gi, m => m[0] === 'S' ? 'Ş' : 'ş')
            .replace(/ş/gi, m => m[0] === 'S' ? 'Ş' : 'ş')
            .replace(/ch/gi, m => m[0] === 'C' ? 'Ç' : 'ç')
            .replace(/ç/gi, m => m[0] === 'C' ? 'Ç' : 'ç')
            .replace(/x/g, 'h').replace(/X/g, 'H')
            .replace(/q/g, 'k').replace(/Q/g, 'K')
            .replace(/o['‘`ʻ’]/gi, 'o')
            .replace(/ö/gi, 'o')
            .replace(/g['‘`ʻ’]/gi, 'g')
            .replace(/ğ/gi, 'g')
            .replace(/['‘`ʻ’]/g, '');
    }

    if (family === 'en') {
        return toEnglishPhonetics(s);
    }

    // Default Latin / Italian / Spanish
    return s
        .replace(/sh/gi, 'sh')
        .replace(/ch/gi, 'ch')
        .replace(/o['‘`ʻ’öÖ]/gi, 'o')
        .replace(/g['‘`ʻ’ğĞ]/gi, 'g')
        .replace(/['‘`ʻ’]/g, '');
}

function speakUzbek(text, slow = false) {
    if (!text || !('speechSynthesis' in window)) return null;
    text = toStdLatin(text);   // voices read the standard spelling

    if (!uzVoiceCache) {
        updateUzbekVoiceCache();
    }

    const info = uzVoiceCache || detectUzbekVoice();
    const family = info ? info.family : 'tr';
    const spokenText = prepareUzbekSpeech(text, family);

    try {
        window.speechSynthesis.cancel();
    } catch (e) {}

    const utterance = new SpeechSynthesisUtterance(spokenText);
    utterance.rate = slow ? 0.65 : 0.88;
    utterance.pitch = 1.02;

    if (info && info.voice) {
        utterance.voice = info.voice;
        utterance.lang = info.lang || info.voice.lang || 'tr-TR';
    } else {
        utterance.lang = 'tr-TR';
    }

    // Keep reference so Garbage Collector does not abort speech
    activeUtterance = utterance;
    window._lingoActiveUtterance = utterance;
    const cleanup = () => {
        if (activeUtterance === utterance) activeUtterance = null;
    };
    utterance.onend = cleanup;
    utterance.onerror = cleanup;

    if (window.Owl && typeof window.Owl.talk === 'function') {
        window.Owl.talk(utterance);
    }

    // 40ms timeout ensures clean execution across Android Chrome and WebKit
    setTimeout(() => {
        try {
            window.speechSynthesis.speak(utterance);
        } catch (err) {
            console.warn('[LingoUz TTS] speak error:', err);
        }
    }, 40);

    return utterance;
}
window.speakUzbek = speakUzbek;

document.addEventListener('DOMContentLoaded', () => {
    // 0. Sound Effects Toggle Button in Header
    SoundFX.updateUi();
    const soundToggleBtn = document.getElementById('soundToggleBtn');
    if (soundToggleBtn) {
        soundToggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            SoundFX.toggle();
        });
    }

    // 2. Play sound when clicking interactive buttons
    document.querySelectorAll('.btn, .nav-pill, .badge-status').forEach(el => {
        el.addEventListener('mouseenter', () => {
            // subtle hover effect if desired
        });
    });

    // 3. Flip Card Toggle for Vocabulary
    document.querySelectorAll('.vocab-card-flipper').forEach(card => {
        card.addEventListener('click', (e) => {
            // Don't flip if clicking audio button directly
            if (e.target.closest('.btn-audio-circle')) return;
            card.classList.toggle('flipped');
            SoundFX.click();
        });
    });

    // 4. Initialize Interactive Matching Game
    if (document.getElementById('matchGameGrid') && window.LESSON_VOCAB) {
        initMatchGame();
    }

    // 5. Interactive Hero Mascot (Lingo) click reaction
    const heroMascotWrap = document.getElementById('heroMascotWrap');
    if (heroMascotWrap) {
        heroMascotWrap.addEventListener('click', () => {
            const owl = document.getElementById('heroOwlMascot') || heroMascotWrap.querySelector('.owl');
            heroMascotWrap.classList.remove('is-bouncing');
            void heroMascotWrap.offsetWidth;
            heroMascotWrap.classList.add('is-bouncing');
            if (window.Owl && owl) Owl.play(owl, 'celebrate', 2200);
            if (typeof SoundFX !== 'undefined') SoundFX.correct();
            speakUzbek('Assalomu alaykum! Men Lingo — sizning o‘zbek tili do‘stingizman. Birga o‘rganamiz!');
        });
    }

    // 5. Initialize Interactive Scene Player
    if (document.getElementById('playerCanvas') && window.LESSON_VOCAB) {
        initScenePlayer();
    }

    // 6. Confetti & Victory sound on result page
    if (document.querySelector('.result-card.passed-card')) {
        SoundFX.fanfare();
        triggerConfetti();
    } else if (document.querySelector('.result-card.failed-card')) {
        SoundFX.encourage();
    }
});

/**
 * Interactive Video Scene Player
 */
let currentPhraseIdx = 0;
let scenePhrases = [];

function initScenePlayer() {
    if (!window.LESSON_VOCAB || window.LESSON_VOCAB.length === 0) return;

    scenePhrases = window.LESSON_VOCAB.slice(0, 5).map(v => ({
        uz: v.example || v.word_uz,
        en: v.word_en,
        word: v.word_uz
    }));

    updateScene();
}

function updateScene() {
    if (scenePhrases.length === 0) return;
    const item = scenePhrases[currentPhraseIdx];

    const phraseEl = document.getElementById('scenePhrase');
    const subEl = document.getElementById('sceneSub');
    const indicatorEl = document.getElementById('phraseIndicator');

    if (phraseEl) phraseEl.innerText = '«' + item.uz + '»';
    if (subEl) subEl.innerText = item.en;
    if (indicatorEl) indicatorEl.innerText = `${currentPhraseIdx + 1} / ${scenePhrases.length}`;
}

function nextPhrase() {
    if (scenePhrases.length === 0) return;
    currentPhraseIdx = (currentPhraseIdx + 1) % scenePhrases.length;
    updateScene();
    SoundFX.click();
    speakCurrentPhrase();
}

function prevPhrase() {
    if (scenePhrases.length === 0) return;
    currentPhraseIdx = (currentPhraseIdx - 1 + scenePhrases.length) % scenePhrases.length;
    updateScene();
    SoundFX.click();
    speakCurrentPhrase();
}

function speakCurrentPhrase() {
    if (scenePhrases[currentPhraseIdx]) {
        speakUzbek(scenePhrases[currentPhraseIdx].word || scenePhrases[currentPhraseIdx].uz);
    }
}

/**
 * Interactive Word-Match Game with Coins and Chimes
 */
let firstCard = null;
let lockBoard = false;
let matchedCount = 0;
let totalPairs = 0;
let scoreCoins = 0;

function initMatchGame() {
    const grid = document.getElementById('matchGameGrid');
    if (!grid || !window.LESSON_VOCAB) return;

    grid.innerHTML = '';
    matchedCount = 0;
    firstCard = null;
    lockBoard = false;
    scoreCoins = 0;

    const vocabSlice = [...window.LESSON_VOCAB].sort(() => Math.random() - 0.5).slice(0, 5);
    totalPairs = vocabSlice.length;

    const matchedEl = document.getElementById('matchedPairsCount');
    const totalEl = document.getElementById('totalPairsCount');
    const winBanner = document.getElementById('gameWinBanner');
    const coinEl = document.getElementById('gameCoinCount');

    if (matchedEl) matchedEl.innerText = '0';
    if (totalEl) totalEl.innerText = totalPairs;
    if (winBanner) winBanner.style.display = 'none';
    if (coinEl) coinEl.innerText = '0';

    const cards = [];
    vocabSlice.forEach((item, index) => {
        cards.push({ id: index, type: 'uz', text: item.word_uz, sound: item.word_uz });
        cards.push({ id: index, type: 'en', text: item.word_en, sound: item.word_uz });
    });

    cards.sort(() => Math.random() - 0.5);

    cards.forEach(c => {
        const div = document.createElement('div');
        div.className = 'match-card';
        div.innerText = c.text;
        div.dataset.id = c.id;
        div.dataset.type = c.type;
        div.dataset.sound = c.sound;

        div.addEventListener('click', () => handleCardClick(div));
        grid.appendChild(div);
    });
}

function handleCardClick(card) {
    if (lockBoard) return;
    if (card === firstCard) return;
    if (card.classList.contains('matched')) return;

    SoundFX.click();
    if (card.dataset.sound) {
        speakUzbek(card.dataset.sound);
    }

    card.classList.add('selected');

    if (!firstCard) {
        firstCard = card;
        return;
    }

    const isMatch = firstCard.dataset.id === card.dataset.id && firstCard.dataset.type !== card.dataset.type;

    if (isMatch) {
        firstCard.classList.remove('selected');
        card.classList.remove('selected');
        firstCard.classList.add('matched');
        card.classList.add('matched');

        matchedCount++;
        scoreCoins += 10;

        SoundFX.coin();
        if (typeof window.showFloatingXP === 'function') {
            window.showFloatingXP(card, '+10');
        }

        const matchedEl = document.getElementById('matchedPairsCount');
        const coinEl = document.getElementById('gameCoinCount');
        if (matchedEl) matchedEl.innerText = matchedCount;
        if (coinEl) coinEl.innerText = scoreCoins;

        firstCard = null;

        if (matchedCount === totalPairs) {
            setTimeout(() => {
                SoundFX.fanfare();
                triggerConfetti();
                const winBanner = document.getElementById('gameWinBanner');
                if (winBanner) winBanner.style.display = 'block';
                document.dispatchEvent(new CustomEvent('lingo:game-won'));
            }, 300);
        }
    } else {
        lockBoard = true;
        SoundFX.wrong();
        if (typeof window.shakeElement === 'function') {
            window.shakeElement(firstCard);
            window.shakeElement(card);
        }
        setTimeout(() => {
            firstCard.classList.remove('selected');
            card.classList.remove('selected');
            firstCard = null;
            lockBoard = false;
        }, 700);
    }
}

/**
 * Quiz Question Selection UI Helper
 */
function selectOption(qId, oIdx) {
    SoundFX.click();
    const block = document.getElementById('q_block_' + qId);
    if (!block) return;

    const labels = block.querySelectorAll('.q-option-label');
    labels.forEach((label, idx) => {
        if (idx === oIdx) {
            label.classList.add('active');
        } else {
            label.classList.remove('active');
        }
    });
}

/**
 * Enrollment Form Password Toggle
 */
function togglePasswordField() {
    SoundFX.click();
    const check = document.getElementById('createAccountCheck');
    const group = document.getElementById('passwordGroup');
    if (check && group) {
        group.style.display = check.checked ? 'block' : 'none';
    }
}

/**
 * High Performance Pure Canvas Celebration Confetti (Zero external CDN)
 */
function triggerConfetti(options = {}) {
    const particleCount = options.particleCount || 85;
    const colors = options.colors || ['#059669', '#2563eb', '#f59e0b', '#ec4899', '#8b5cf6', '#10b981', '#f43f5e', '#06b6d4'];

    let canvas = document.getElementById('lingoConfettiCanvas');
    if (!canvas) {
        canvas = document.createElement('canvas');
        canvas.id = 'lingoConfettiCanvas';
        canvas.style.position = 'fixed';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100vw';
        canvas.style.height = '100vh';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '99999';
        document.body.appendChild(canvas);
    }

    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const pieces = [];
    const originX = (options.origin && options.origin.x != null) ? options.origin.x * canvas.width : canvas.width / 2;
    const originY = (options.origin && options.origin.y != null) ? options.origin.y * canvas.height : canvas.height * 0.45;

    for (let i = 0; i < particleCount; i++) {
        const angle = (Math.PI * 2 * i) / particleCount + (Math.random() - 0.5) * 0.8;
        const speed = 4 + Math.random() * 9;
        pieces.push({
            x: originX,
            y: originY,
            vx: Math.cos(angle) * speed * (0.8 + Math.random() * 0.6),
            vy: Math.sin(angle) * speed - (3 + Math.random() * 4),
            size: 7 + Math.random() * 7,
            color: colors[Math.floor(Math.random() * colors.length)],
            rotation: Math.random() * 360,
            rotationSpeed: (Math.random() - 0.5) * 14,
            opacity: 1,
            shape: Math.random() > 0.4 ? 'rect' : 'circle'
        });
    }

    let startTime = null;
    const duration = 2200; // ms

    function render(timestamp) {
        if (!startTime) startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = elapsed / duration;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        pieces.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            p.vy += 0.24; // gravity
            p.vx *= 0.985; // drag
            p.rotation += p.rotationSpeed;
            p.opacity = Math.max(0, 1 - progress * 1.15);

            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate((p.rotation * Math.PI) / 180);
            ctx.globalAlpha = p.opacity;
            ctx.fillStyle = p.color;

            if (p.shape === 'rect') {
                ctx.fillRect(-p.size / 2, -p.size / 3, p.size, p.size / 1.5);
            } else {
                ctx.beginPath();
                ctx.arc(0, 0, p.size / 2.4, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.restore();
        });

        if (progress < 1) {
            requestAnimationFrame(render);
        } else {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }
    }
    requestAnimationFrame(render);
}
window.triggerConfetti = triggerConfetti;
window.confetti = triggerConfetti;

/**
 * Responsive Mobile Drawer Navigation
 */
function initMobileDrawer() {
    const toggleBtn = document.getElementById('menuToggle');
    const drawer = document.getElementById('mobileDrawer');
    const backdrop = document.getElementById('drawerBackdrop');
    const closeBtn = document.getElementById('drawerClose');

    if (!toggleBtn || !drawer || !backdrop) return;

    function openDrawer() {
        if (typeof SoundFX !== 'undefined') SoundFX.click();
        drawer.classList.add('open');
        backdrop.classList.add('open');
        document.body.classList.add('drawer-open');
    }

    function closeDrawer() {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
        document.body.classList.remove('drawer-open');
    }

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        openDrawer();
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (typeof SoundFX !== 'undefined') SoundFX.click();
            closeDrawer();
        });
    }

    backdrop.addEventListener('click', () => {
        if (typeof SoundFX !== 'undefined') SoundFX.click();
        closeDrawer();
    });

    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.classList.contains('open')) {
            closeDrawer();
        }
    });

    // Close when clicking any link inside drawer
    const links = drawer.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', () => {
            closeDrawer();
        });
    });
}

// Auto-initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileDrawer);
} else {
    initMobileDrawer();
}

// Any [data-speak] element reads its text aloud (the lesson page has its own richer handler).
document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-speak]');
    if (el) speakUzbek(el.dataset.speak);
});

// ============================================================================
// Uzbek Speech Recognition & Pronunciation Evaluator (Web Speech API)
// ============================================================================

function normalizeSpeech(s) {
    if (!s) return '';
    s = String(s).toLowerCase().trim();
    // Convert Cyrillic Uzbek to Latin if speech engine outputs Cyrillic
    const cyr = {
        'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'ғ': 'ğ', 'д': 'd',
        'е': 'e', 'ё': 'yo', 'ж': 'j', 'з': 'z', 'и': 'i', 'й': 'y',
        'к': 'k', 'қ': 'q', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o',
        'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u', 'ў': 'ö',
        'ф': 'f', 'х': 'h', 'ҳ': 'h', 'ч': 'ç', 'ш': 'ş', 'ъ': '',
        'ь': '', 'э': 'e', 'ю': 'yu', 'я': 'ya'
    };
    for (const [c, l] of Object.entries(cyr)) {
        s = s.replaceAll(c, l);
    }
    s = s.replace(/o['‘`ʻ’]/g, 'ö')
         .replace(/g['‘`ʻ’]/g, 'ğ')
         .replace(/sh/g, 'ş')
         .replace(/ch/g, 'ç')
         .replace(/x/g, 'h'); // smooth x and h for speech recognition
    s = s.replace(/[.,!?«»"“”:;()\[\]\-_/\\]/g, '');
    return s.replace(/\s+/g, ' ').trim();
}

function levenshteinDistance(a, b) {
    const m = a.length, n = b.length;
    if (m === 0) return n;
    if (n === 0) return m;
    const dp = Array.from({ length: m + 1 }, () => new Array(n + 1).fill(0));
    for (let i = 0; i <= m; i++) dp[i][0] = i;
    for (let j = 0; j <= n; j++) dp[0][j] = j;
    for (let i = 1; i <= m; i++) {
        for (let j = 1; j <= n; j++) {
            const cost = a[i - 1] === b[j - 1] ? 0 : 1;
            dp[i][j] = Math.min(
                dp[i - 1][j] + 1,
                dp[i][j - 1] + 1,
                dp[i - 1][j - 1] + cost
            );
        }
    }
    return dp[m][n];
}

function evaluateSpeech(target, recognized, alternatives = []) {
    const candidates = [recognized, ...alternatives].filter(Boolean);
    const normTarget = normalizeSpeech(target);
    if (!normTarget || !candidates.length) {
        return { score: 0, ok: false, normTarget, recognized: recognized || '' };
    }

    let bestScore = 0;
    let bestRec = recognized;

    for (const cand of candidates) {
        const normCand = normalizeSpeech(cand);
        if (normCand === normTarget) {
            bestScore = 100;
            bestRec = cand;
            break;
        }
        if (normCand.includes(normTarget) || normTarget.includes(normCand)) {
            const sc = Math.min(100, Math.round((Math.min(normTarget.length, normCand.length) / Math.max(normTarget.length, normCand.length)) * 100) + 15);
            if (sc > bestScore) {
                bestScore = Math.min(98, sc);
                bestRec = cand;
            }
        }
        const maxLen = Math.max(normTarget.length, normCand.length);
        const dist = levenshteinDistance(normTarget, normCand);
        const sim = Math.max(0, (maxLen - dist) / maxLen);
        const sc = Math.round(sim * 100);
        if (sc > bestScore) {
            bestScore = sc;
            bestRec = cand;
        }
    }

    const ok = bestScore >= 70; // 70% match is passing
    return {
        score: bestScore,
        ok,
        normTarget,
        recognized: bestRec,
        target
    };
}

class SpeechChecker {
    constructor() {
        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        this.isSupported = !!SpeechRec;
        this.activeRecognition = null;
    }

    start({ onStart, onResult, onError, onEnd, lang = 'uz-UZ' } = {}) {
        if (!this.isSupported) {
            onError && onError({ error: 'not_supported', message: 'Brauzeringiz ovoz tanishni qo‘llab-quvvatlamaydi' });
            return null;
        }
        if (this.activeRecognition) {
            try { this.activeRecognition.abort(); } catch (_) {}
        }
        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        const rec = new SpeechRec();
        rec.lang = lang;
        rec.continuous = false;
        rec.interimResults = false;
        rec.maxAlternatives = 5;

        let hasResult = false;

        rec.onstart = () => {
            onStart && onStart();
        };

        rec.onresult = (event) => {
            hasResult = true;
            const alternatives = [];
            for (let i = 0; i < event.results[0].length; i++) {
                alternatives.push(event.results[0][i].transcript);
            }
            const primary = event.results[0][0].transcript;
            onResult && onResult(primary, alternatives);
        };

        rec.onerror = (e) => {
            onError && onError(e);
        };

        rec.onend = () => {
            this.activeRecognition = null;
            onEnd && onEnd(hasResult);
        };

        try {
            rec.start();
            this.activeRecognition = rec;
        } catch (err) {
            onError && onError(err);
        }
        return rec;
    }

    stop() {
        if (this.activeRecognition) {
            try { this.activeRecognition.stop(); } catch (_) {}
            this.activeRecognition = null;
        }
    }
}

window.normalizeSpeech = normalizeSpeech;
window.levenshteinDistance = levenshteinDistance;
window.evaluateSpeech = evaluateSpeech;
window.SpeechChecker = SpeechChecker;
window.speechChecker = new SpeechChecker();

function showSpeechToast(message, type = 'info', duration = 3500) {
    let toast = document.getElementById('lingoSpeechToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'lingoSpeechToast';
        toast.className = 'speech-toast';
        document.body.appendChild(toast);
    }
    toast.className = 'speech-toast ' + (type === 'success' ? 'is-success' : type === 'retry' ? 'is-retry' : '');
    toast.innerHTML = uzShow(message);
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
        toast.classList.remove('show');
    }, duration);
}
window.showSpeechToast = showSpeechToast;

// Global handler for [data-check-speech] buttons
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-check-speech]');
    if (!btn) return;
    e.stopPropagation();

    const targetWord = btn.dataset.checkSpeech;
    if (!targetWord) return;

    if (!window.speechChecker.isSupported) {
        showSpeechToast('<svg class="ui-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg> Brauzeringiz mikrofon orqali ovozni tanishni qo‘llab-quvvatlamaydi (Chrome yoki Edge tavsiya etiladi).', 'retry', 4000);
        return;
    }

    if (btn.classList.contains('is-recording')) {
        window.speechChecker.stop();
        btn.classList.remove('is-recording');
        return;
    }

    btn.classList.add('is-recording');
    showSpeechToast('<svg class="ui-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/></svg> Tinglanmoqda... «<strong>' + targetWord + '</strong>» deb ayting!', 'info', 5000);

    window.speechChecker.start({
        lang: 'uz-UZ',
        onStart: () => {},
        onResult: (primary, alternatives) => {
            btn.classList.remove('is-recording');
            const res = evaluateSpeech(targetWord, primary, alternatives);
            if (res.ok) {
                showSpeechToast(`<svg class="ui-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg> <strong>${res.score}% moslik!</strong> Ajoyib talaffuz: «${res.recognized}»`, 'success', 3500);
                if (typeof SoundFX !== 'undefined') SoundFX.correct();
                if (typeof window.showFloatingXP === 'function') window.showFloatingXP(btn, '+10 XP');
                const owl = document.querySelector('[data-owl]');
                if (window.Owl && owl) Owl.play(owl, 'celebrate', 1500);
            } else {
                showSpeechToast(`<svg class="ui-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg> <strong>${res.score}%</strong>. Eshitildi: «${res.recognized}». Qayta urinib ko‘ring!`, 'retry', 3500);
                if (typeof SoundFX !== 'undefined') SoundFX.wrong();
                if (typeof window.shakeElement === 'function') window.shakeElement(btn);
                const owl = document.querySelector('[data-owl]');
                if (window.Owl && owl) Owl.play(owl, 'encourage', 1500);
            }
        },
        onError: (err) => {
            btn.classList.remove('is-recording');
            if (err.error === 'no-speech') {
                showSpeechToast('Ovoz eshitilmadi. Qayta urinib ko‘ring.', 'retry', 2500);
            } else if (err.error === 'not-allowed') {
                showSpeechToast('<svg class="ui-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg> Mikrofonga ruxsat berilmadi. Iltimos, brauzerda mikrofonni yoqing.', 'retry', 3500);
            } else {
                showSpeechToast('Xatolik yuz berdi. Qayta urinib ko‘ring.', 'retry', 2500);
            }
        },
        onEnd: () => {
            btn.classList.remove('is-recording');
        }
    });
});

// Show/hide toggle on every password field (login, register, profile, admin forms).
(function () {
    const L = (s) => uzShow((window.I18N && window.I18N[s]) || s);
    const svg = (paths) => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + paths + '</svg>';
    const EYE = svg('<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>');
    const EYE_OFF = svg('<path d="M9.9 4.2A10 10 0 0 1 12 4c6.5 0 10 7 10 7a17 17 0 0 1-2.2 3.2M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M14.1 14.1a3 3 0 1 1-4.2-4.2"/><line x1="2" y1="2" x2="22" y2="22"/>');
    function enhance(input) {
        if (input.dataset.pwToggle) return;
        input.dataset.pwToggle = '1';
        const wrap = document.createElement('div');
        wrap.className = 'pw-field';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'pw-toggle';
        const sync = () => {
            const shown = input.type === 'text';
            btn.innerHTML = shown ? EYE_OFF : EYE;
            btn.setAttribute('aria-label', L(shown ? 'Parolni yashirish' : 'Parolni ko‘rsatish'));
            btn.setAttribute('aria-pressed', shown ? 'true' : 'false');
            btn.title = btn.getAttribute('aria-label');
        };
        btn.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            sync();
            input.focus({ preventScroll: true });
        });
        // Never submit a visible password field: browsers then skip saving it as a password.
        input.form && input.form.addEventListener('submit', () => { input.type = 'password'; sync(); });
        sync();
        wrap.appendChild(btn);
    }
    const run = () => document.querySelectorAll('input[type="password"]').forEach(enhance);
    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', run) : run();
})();
