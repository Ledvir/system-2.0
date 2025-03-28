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
