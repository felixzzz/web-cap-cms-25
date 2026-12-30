import _ from 'lodash';
import Swal from 'sweetalert2';
import axios from 'axios';
import * as Popper from '@popperjs/core';
import $ from 'jquery';
import * as bootstrap from 'bootstrap';

window._ = _;
window.Swal = Swal;
window.Popper = Popper;
window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
