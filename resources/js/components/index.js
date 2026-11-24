import focus from '@alpinejs/focus';
import mask from '@alpinejs/mask';
import collapse from '@alpinejs/collapse';
import { parityInteractions } from '@parity/alpine';
import { register, registry } from '@core/alpine/registry.js';
import { descriptor as header } from '@core/header.js';
import { descriptor as themeSwitcher } from '@components/ui/themeSwitcher.js';
import { descriptor as drawer } from '@components/ui/drawer.js';
import { descriptor as dialog } from '@components/ui/dialog.js';
import { descriptor as combobox } from '@components/forms/combobox.js';
import { descriptor as switchControl } from '@components/forms/switch.js';
import { descriptor as dropdown } from '@components/ui/dropdown.js';
import { descriptor as segment } from '@components/ui/segment.js';
import { descriptor as video } from '@components/content/video.js';
import { descriptor as carousel } from '@components/organizers/carousel.js';
import { descriptor as imageSlider } from '@components/content/imageSlider.js';
import { descriptor as smoothScroll } from '@core/smoothScroll.js';
import { descriptor as press } from '@core/press.js';
import { descriptor as scrollSpy } from '@core/scrollSpy.js';

registry.plugin(focus);
registry.plugin(mask);
registry.plugin(collapse);
registry.plugin(parityInteractions);

[
    header,
    themeSwitcher,
    drawer,
    dialog,
    combobox,
    switchControl,
    dropdown,
    segment,
    video,
    carousel,
    imageSlider,
    smoothScroll,
    press,
    scrollSpy,
].forEach((descriptor) => register(registry, descriptor));

export { registry };
