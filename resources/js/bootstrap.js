import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import './config';
import './color-modes';

// CoreUI and necessary plugins

// Import all of CoreUI's JS
import * as coreui from '@coreui/coreui'

window.coreui = coreui

import 'simplebar';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
