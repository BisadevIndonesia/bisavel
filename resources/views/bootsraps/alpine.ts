// resources/js/alpine.ts

import collapse from '@alpinejs/collapse';
import Alpine from 'alpinejs';

import { toc } from '../components/docs/toc';

declare global {
    interface Window {
        Alpine: typeof Alpine;
    }
}

// Plugin
Alpine.plugin(collapse)

// Components
Alpine.data('toc', toc);


window.Alpine = Alpine;

export default Alpine;