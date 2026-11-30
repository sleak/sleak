import { defineComponent } from '@core/components/registry.js';
/**
 * Video component for Alpine.js
 * Supports MP4 and YouTube videos with play/pause control
 */

export function video(config = {}) {
    return {
        config: {
            type: 'video',
            videoUrl: null,
            youtubeId: null,
            containerId: null,
            autoplay: false,
            mute: true,
            background: false,
            ...config,
        },
        videoPlaying: false,
        videoEl: null,
        ytPlayer: null,
        ytReady: false,

        async init() {
            if (this.config.type === 'youtube') {
                await loadYouTubeAPI();
                this.createYTPlayer();
            } else {
                this.videoEl = this.$refs.videoEl;
                if (this.videoEl) {
                    this.videoEl.addEventListener('play', () => { this.videoPlaying = true; });
                    this.videoEl.addEventListener('pause', () => { this.videoPlaying = false; });
                    this.videoPlaying = !this.videoEl.paused;
                }
            }
        },

        toggleVideo() {
            if (this.config.type === 'youtube') {
                if (!this.ytReady) return;

                try {
                    if (this.videoPlaying) {
                        this.ytPlayer.pauseVideo();
                    } else {
                        this.ytPlayer.playVideo();
                    }
                } catch (e) {
                    console.warn('[video] YouTube toggle failed:', e);
                }
            } else if (this.videoEl) {
                if (this.videoEl.paused) {
                    this.videoEl.play();
                } else {
                    this.videoEl.pause();
                }
            }
        },

        createYTPlayer() {
            const el = document.getElementById(this.config.containerId);
            if (!el) return;

            const playerVars = {
                autoplay: this.config.autoplay ? 1 : 0,
                mute: this.config.mute ? 1 : 0,
                controls: this.config.background ? 0 : 1,
                playsinline: 1,
            };

            if (this.config.background) {
                playerVars.loop = 1;
                playerVars.playlist = this.config.youtubeId;
                playerVars.disablekb = 1;
                playerVars.fs = 0;
                playerVars.rel = 0;
                playerVars.iv_load_policy = 3;
            }

            this.ytPlayer = new window.YT.Player(this.config.containerId, {
                width: '100%',
                height: '100%',
                videoId: this.config.youtubeId,
                playerVars,
                events: {
                    onReady: () => {
                        this.ytReady = true;
                    },
                    onStateChange: (e) => {
                        this.videoPlaying = e.data === window.YT.PlayerState.PLAYING;
                    },
                },
            });
        },
    };
}

/**
 * Shared YouTube IFrame API loader.
 * Returns a Promise that resolves when the API is ready.
 * Safe to call from multiple components — only loads the script once.
 */
function loadYouTubeAPI() {
    if (!window._ytApiPromise) {
        window._ytApiPromise = new Promise((resolve) => {
            if (window.YT && window.YT.Player) {
                resolve();
                return;
            }

            const prev = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = () => {
                if (prev) prev();
                resolve();
            };

            if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
                const tag = document.createElement('script');
                tag.src = 'https://www.youtube.com/iframe_api';
                document.head.appendChild(tag);
            }
        });
    }

    return window._ytApiPromise;
}

export const descriptor = defineComponent('video', video);
