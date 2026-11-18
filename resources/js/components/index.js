import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';
import { register, registry } from '@core/alpine/registry.js';
import { descriptor as header } from '@core/header.js';
import { descriptor as themeSwitcher } from '@components/ui/themeSwitcher.js';
import { descriptor as offcanvas } from '@components/ui/offcanvas.js';
import { descriptor as modal } from '@components/ui/modal.js';
import { descriptor as combobox } from '@components/forms/combobox.js';
import { descriptor as dropdown } from '@components/ui/dropdown.js';
import { descriptor as segment } from '@components/ui/segment.js';
import { descriptor as accordion } from '@components/organizers/accordion.js';
import { descriptor as tabs } from '@components/organizers/tabs.js';
import { descriptor as video } from '@components/content/video.js';
import { descriptor as carousel } from '@components/organizers/carousel.js';
import { descriptor as imageSlider } from '@components/content/imageSlider.js';
import { descriptor as smoothScroll } from '@core/smoothScroll.js';
import { descriptor as scrollSpy } from '@core/scrollSpy.js';

registry.plugin(focus);
registry.plugin(mask);
registry.plugin(collapse);

[
    header,
    themeSwitcher,
    offcanvas,
    modal,
    combobox,
    dropdown,
    segment,
    accordion,
    tabs,
    video,
    carousel,
    imageSlider,
    smoothScroll,
    scrollSpy,
].forEach((descriptor) => register(registry, descriptor));

export { registry };
