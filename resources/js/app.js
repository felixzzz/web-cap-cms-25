import { createApp } from 'vue';

import ExampleComponent from './components/ExampleComponent.vue';
import ImageComponent from './components/ImageComponent.vue';
import UploadFileComponent from './components/UploadFileComponent.vue';
import UploadVideoComponent from './components/UploadVideoComponent.vue';
import ImageShowComponent from './components/ImageShowComponent.vue';
import RepeaterPageComponent from './components/RepeaterPageComponent.vue';
import RepeaterEnComponent from './components/RepeaterEnComponent.vue';
import RepeaterComponent from './components/RepeaterComponent.vue';
import RepeaterComponent2 from './components/RepeaterComponent2.vue';
import RepeaterShowComponent from './components/RepeaterShowComponent.vue';
import AccordionRepeaterComponent from './components/AccordionRepeaterComponent.vue';
import BlockManagerComponent from './components/component-base/BlockManagerComponent.vue';

const appElement = document.getElementById('app');

if (appElement) {
    const app = createApp({});

    app.component('example-component', ExampleComponent);
    app.component('image-component', ImageComponent);
    app.component('upload-component', UploadFileComponent);
    app.component('video-component', UploadVideoComponent);
    app.component('image-show-component', ImageShowComponent);
    app.component('repeater-page-component', RepeaterPageComponent);
    app.component('repeater-en-component', RepeaterEnComponent);
    app.component('repeater-component', RepeaterComponent);
    app.component('repeater-component2', RepeaterComponent2);
    app.component('repeater-show-component', RepeaterShowComponent);
    app.component('accordion-repeater-component', AccordionRepeaterComponent);
    app.component('block-manager-component', BlockManagerComponent);

    app.mount('#app');
}
