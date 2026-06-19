// vite.config.js
import { defineConfig } from "file:///F:/Kandura-Final-Project-Kandura-15/node_modules/vite/dist/node/index.js";
import laravel from "file:///F:/Kandura-Final-Project-Kandura-15/node_modules/laravel-vite-plugin/dist/index.js";
var vite_config_default = defineConfig({
  plugins: [
    laravel({
      input: [
        /**
         * ================================
         * Config images Files
         * =================================
         */
        "resources/js/apps/mailbox.js",
        "resources/js/apps/mailbox-custom.js",
        "resources/js/laravel-app.js",
        "resources/scss/auth.scss",
        "resources/js/dashboard/analytics.js",
        /**
         * ================================
         * Project Base Javascript Files
         * =================================
         */
        // 'resources/global-plugins/bootstrap/js/bootstrap.bundle.min.js',
        // 'resources/global-plugins/perfect-scrollbar/perfect-scrollbar.min.js',
        // 'resources/global-plugins/mousetrap/mousetrap.min.js',
        // 'resources/global-plugins/waves/waves.min.js',
        /**
         * =======================
         * Assets Files
         * =======================
         */
        // Loader
        "resources/layouts/horizontal-light-menu/loader.js",
        // Structure
        // Horizontal Light Menu
        "resources/scss/layouts/horizontal-light-menu/light/structure.scss",
        "resources/scss/layouts/horizontal-light-menu/dark/structure.scss",
        "resources/scss/layouts/horizontal-light-menu/light/loader.scss",
        "resources/scss/layouts/horizontal-light-menu/dark/loader.scss",
        // Main
        "resources/scss/light/assets/main.scss",
        "resources/scss/dark/assets/main.scss",
        // Secondary Files
        "resources/scss/light/assets/scrollspyNav.scss",
        "resources/scss/light/assets/custom.scss",
        "resources/scss/dark/assets/scrollspyNav.scss",
        "resources/scss/dark/assets/custom.scss",
        // Assets Files
        /**
         * Light
         */
        "resources/scss/assets/custom/design-details.scss",
        "resources/js/apps/custom-design-details.js",
        "resources/scss/assets/custom/permissions-custom.scss",
        "resources/js/apps/permissions-custom.js",
        "resources/scss/assets/custom/order-details.scss",
        // --- Apps
        "resources/scss/light/assets/pages/customer-list.scss",
        "resources/scss/light/assets/apps/blog-create.scss",
        "resources/scss/light/assets/apps/blog-post.scss",
        "resources/scss/light/assets/apps/chat.scss",
        "resources/scss/light/assets/apps/contacts.scss",
        "resources/scss/light/assets/apps/ecommerce-create.scss",
        "resources/scss/light/assets/apps/ecommerce-details.scss",
        "resources/scss/light/assets/apps/invoice-add.scss",
        "resources/scss/light/assets/apps/invoice-edit.scss",
        "resources/scss/light/assets/apps/invoice-list.scss",
        "resources/scss/light/assets/apps/invoice-preview.scss",
        "resources/scss/light/assets/apps/mailbox.scss",
        "resources/scss/light/assets/apps/notes.scss",
        "resources/scss/light/assets/apps/scrumboard.scss",
        "resources/scss/light/assets/apps/todolist.scss",
        // --- Authentication
        "resources/scss/light/assets/authentication/auth-boxed.scss",
        "resources/scss/light/assets/authentication/auth-cover.scss",
        // --- Componenets
        "resources/scss/light/assets/components/accordions.scss",
        "resources/scss/light/assets/components/carousel.scss",
        "resources/scss/light/assets/components/flags.scss",
        "resources/scss/light/assets/components/font-icons.scss",
        "resources/scss/light/assets/components/list-group.scss",
        "resources/scss/light/assets/components/media_object.scss",
        "resources/scss/light/assets/components/modal.scss",
        "resources/scss/light/assets/components/tabs.scss",
        "resources/scss/light/assets/components/timeline.scss",
        // --- Dashbaord
        "resources/scss/light/assets/dashboard/dash_1.scss",
        "resources/scss/light/assets/dashboard/dash_2.scss",
        // --- Elements
        "resources/scss/light/assets/elements/alert.scss",
        "resources/scss/light/assets/elements/color_library.scss",
        "resources/scss/light/assets/elements/custom-pagination.scss",
        "resources/scss/light/assets/elements/custom-tree_view.scss",
        "resources/scss/light/assets/elements/custom-typography.scss",
        "resources/scss/light/assets/elements/infobox.scss",
        "resources/scss/light/assets/elements/popover.scss",
        "resources/scss/light/assets/elements/search.scss",
        "resources/scss/light/assets/elements/tooltip.scss",
        // --- Forms
        "resources/scss/light/assets/forms/switches.scss",
        // --- Pages
        "resources/scss/light/assets/pages/contact_us.scss",
        "resources/scss/light/assets/pages/faq.scss",
        "resources/scss/light/assets/pages/knowledge_base.scss",
        "resources/scss/light/assets/pages/error/error.scss",
        "resources/scss/light/assets/pages/error/style-maintanence.scss",
        // --- Users
        "resources/scss/light/assets/users/account-setting.scss",
        "resources/scss/light/assets/users/user-profile.scss",
        // --- Widgets
        "resources/scss/light/assets/widgets/modules-widgets.scss",
        /**
         * Dark
         */
        // --- Apps
        "resources/scss/dark/assets/apps/blog-create.scss",
        "resources/scss/dark/assets/apps/blog-post.scss",
        "resources/scss/dark/assets/apps/chat.scss",
        "resources/scss/dark/assets/apps/contacts.scss",
        "resources/scss/dark/assets/apps/ecommerce-create.scss",
        "resources/scss/dark/assets/apps/ecommerce-details.scss",
        "resources/scss/dark/assets/apps/invoice-add.scss",
        "resources/scss/dark/assets/apps/invoice-edit.scss",
        "resources/scss/dark/assets/apps/invoice-list.scss",
        "resources/scss/dark/assets/apps/invoice-preview.scss",
        "resources/scss/dark/assets/apps/mailbox.scss",
        "resources/scss/dark/assets/apps/notes.scss",
        "resources/scss/dark/assets/apps/scrumboard.scss",
        "resources/scss/dark/assets/apps/todolist.scss",
        // --- Authentication
        "resources/scss/dark/assets/authentication/auth-boxed.scss",
        "resources/scss/dark/assets/authentication/auth-cover.scss",
        // --- Componenets
        "resources/scss/dark/assets/components/accordions.scss",
        "resources/scss/dark/assets/components/carousel.scss",
        "resources/scss/dark/assets/components/flags.scss",
        "resources/scss/dark/assets/components/font-icons.scss",
        "resources/scss/dark/assets/components/list-group.scss",
        "resources/scss/dark/assets/components/media_object.scss",
        "resources/scss/dark/assets/components/modal.scss",
        "resources/scss/dark/assets/components/tabs.scss",
        "resources/scss/dark/assets/components/timeline.scss",
        // --- Dashbaord
        "resources/scss/dark/assets/dashboard/dash_1.scss",
        "resources/scss/dark/assets/dashboard/dash_2.scss",
        // --- Elements
        "resources/scss/dark/assets/elements/alert.scss",
        "resources/scss/dark/assets/elements/color_library.scss",
        "resources/scss/dark/assets/elements/custom-pagination.scss",
        "resources/scss/dark/assets/elements/custom-tree_view.scss",
        "resources/scss/dark/assets/elements/custom-typography.scss",
        "resources/scss/dark/assets/elements/infobox.scss",
        "resources/scss/dark/assets/elements/popover.scss",
        "resources/scss/dark/assets/elements/search.scss",
        "resources/scss/dark/assets/elements/tooltip.scss",
        // --- Forms
        "resources/scss/dark/assets/forms/switches.scss",
        // --- Pages
        "resources/scss/dark/assets/pages/contact_us.scss",
        "resources/scss/dark/assets/pages/faq.scss",
        "resources/scss/dark/assets/pages/knowledge_base.scss",
        "resources/scss/dark/assets/pages/error/error.scss",
        "resources/scss/dark/assets/pages/error/style-maintanence.scss",
        // --- Users
        "resources/scss/dark/assets/users/account-setting.scss",
        "resources/scss/dark/assets/users/user-profile.scss",
        // --- Widgets
        "resources/scss/dark/assets/widgets/modules-widgets.scss",
        /**
         * =======================
         * Assets JS Files
         * =======================
         */
        // Outer Files
        "resources/js/custom.js",
        "resources/js/scrollspyNav.js",
        // APPS
        "resources/js/apps/blog-create.js",
        "resources/js/apps/chat.js",
        "resources/js/apps/contact.js",
        "resources/js/apps/ecommerce-create.js",
        "resources/js/apps/ecommerce-details.js",
        "resources/js/apps/invoice-add.js",
        "resources/js/apps/invoice-edit.js",
        "resources/js/apps/invoice-list.js",
        "resources/js/apps/invoice-preview.js",
        "resources/js/apps/mailbox.js",
        "resources/js/apps/notes.js",
        "resources/js/apps/scrumboard.js",
        "resources/js/apps/todoList.js",
        // Auth
        "resources/js/authentication/auth-cover.js",
        "resources/js/authentication/form-2.js",
        "resources/js/authentication/2-Step-Verification.js",
        // Components
        "resources/js/components/notification/custom-snackbar.js",
        "resources/js/components/custom-carousel.js",
        // Dashboard
        "resources/js/dashboard/dash_1.js",
        "resources/js/dashboard/dash_2.js",
        // Elements
        "resources/js/elements/popovers.js",
        "resources/js/elements/custom-search.js",
        "resources/js/elements/tooltip.js",
        // Forms
        "resources/js/forms/bootstrap_validation/bs_validation_script.js",
        "resources/js/forms/custom-clipboard.js",
        // Pages
        "resources/js/pages/faq.js",
        "resources/js/pages/knowledge-base.js",
        // Users
        "resources/js/users/account-settings.js",
        // Widget
        "resources/js/widgets/modules-widgets.js",
        /**
         * =======================
         * Plugins Files
         * =======================
         */
        /**
         * Light
         */
        "resources/scss/light/plugins/apex/custom-apexcharts.scss",
        "resources/scss/light/plugins/autocomplete/css/custom-autoComplete.scss",
        "resources/scss/light/plugins/bootstrap-range-Slider/bootstrap-slider.scss",
        "resources/scss/light/plugins/bootstrap-touchspin/custom-jquery.bootstrap-touchspin.min.scss",
        "resources/scss/light/plugins/clipboard/custom-clipboard.scss",
        "resources/scss/light/plugins/drag-and-drop/dragula/example.scss",
        "resources/scss/light/plugins/editors/markdown/simplemde.min.scss",
        "resources/scss/light/plugins/editors/quill/quill.snow.scss",
        "resources/scss/light/plugins/filepond/custom-filepond.scss",
        "resources/scss/light/plugins/flatpickr/custom-flatpickr.scss",
        "resources/scss/light/plugins/fullcalendar/custom-fullcalendar.scss",
        "resources/scss/light/plugins/loaders/custom-loader.scss",
        "resources/scss/light/plugins/notification/snackbar/custom-snackbar.scss",
        "resources/scss/light/plugins/noUiSlider/custom-nouiSlider.scss",
        "resources/scss/light/plugins/perfect-scrollbar/perfect-scrollbar.scss",
        "resources/scss/light/plugins/pricing-table/css/component.scss",
        "resources/scss/light/plugins/splide/custom-splide.min.scss",
        "resources/scss/light/plugins/stepper/custom-bsStepper.scss",
        "resources/scss/light/plugins/sweetalerts2/custom-sweetalert.scss",
        "resources/scss/light/plugins/table/datatable/dt-global_style.scss",
        "resources/scss/light/plugins/table/datatable/custom_dt_custom.scss",
        "resources/scss/light/plugins/table/datatable/custom_dt_miscellaneous.scss",
        "resources/scss/light/plugins/tagify/custom-tagify.scss",
        "resources/scss/light/plugins/tomSelect/custom-tomSelect.scss",
        /**
         * Dark
         */
        "resources/scss/dark/plugins/apex/custom-apexcharts.scss",
        "resources/scss/dark/plugins/autocomplete/css/custom-autoComplete.scss",
        "resources/scss/dark/plugins/bootstrap-range-Slider/bootstrap-slider.scss",
        "resources/scss/dark/plugins/bootstrap-touchspin/custom-jquery.bootstrap-touchspin.min.scss",
        "resources/scss/dark/plugins/clipboard/custom-clipboard.scss",
        "resources/scss/dark/plugins/drag-and-drop/dragula/example.scss",
        "resources/scss/dark/plugins/editors/markdown/simplemde.min.scss",
        "resources/scss/dark/plugins/editors/quill/quill.snow.scss",
        "resources/scss/dark/plugins/filepond/custom-filepond.scss",
        "resources/scss/dark/plugins/flatpickr/custom-flatpickr.scss",
        "resources/scss/dark/plugins/fullcalendar/custom-fullcalendar.scss",
        "resources/scss/dark/plugins/loaders/custom-loader.scss",
        "resources/scss/dark/plugins/notification/snackbar/custom-snackbar.scss",
        "resources/scss/dark/plugins/noUiSlider/custom-nouiSlider.scss",
        "resources/scss/dark/plugins/perfect-scrollbar/perfect-scrollbar.scss",
        "resources/scss/dark/plugins/pricing-table/css/component.scss",
        "resources/scss/dark/plugins/splide/custom-splide.min.scss",
        "resources/scss/dark/plugins/stepper/custom-bsStepper.scss",
        "resources/scss/dark/plugins/sweetalerts2/custom-sweetalert.scss",
        "resources/scss/dark/plugins/table/datatable/dt-global_style.scss",
        "resources/scss/dark/plugins/table/datatable/custom_dt_custom.scss",
        "resources/scss/dark/plugins/table/datatable/custom_dt_miscellaneous.scss",
        "resources/scss/dark/plugins/tagify/custom-tagify.scss",
        "resources/scss/dark/plugins/tomSelect/custom-tomSelect.scss",
        "resources/js/scrollspyNav.js",
        // تشغيل ملف الـ JS الخاص بالقائمة الأفقية
        "resources/layouts/horizontal-light-menu/app.js"
      ],
      refresh: true
    })
  ]
});
export {
  vite_config_default as default
};
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsidml0ZS5jb25maWcuanMiXSwKICAic291cmNlc0NvbnRlbnQiOiBbImNvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9kaXJuYW1lID0gXCJGOlxcXFxLYW5kdXJhLUZpbmFsLVByb2plY3QtS2FuZHVyYS0xNVwiO2NvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9maWxlbmFtZSA9IFwiRjpcXFxcS2FuZHVyYS1GaW5hbC1Qcm9qZWN0LUthbmR1cmEtMTVcXFxcdml0ZS5jb25maWcuanNcIjtjb25zdCBfX3ZpdGVfaW5qZWN0ZWRfb3JpZ2luYWxfaW1wb3J0X21ldGFfdXJsID0gXCJmaWxlOi8vL0Y6L0thbmR1cmEtRmluYWwtUHJvamVjdC1LYW5kdXJhLTE1L3ZpdGUuY29uZmlnLmpzXCI7aW1wb3J0IHsgZGVmaW5lQ29uZmlnIH0gZnJvbSAndml0ZSc7XG5pbXBvcnQgbGFyYXZlbCBmcm9tICdsYXJhdmVsLXZpdGUtcGx1Z2luJztcblxuZXhwb3J0IGRlZmF1bHQgZGVmaW5lQ29uZmlnKHtcbiAgICBwbHVnaW5zOiBbXG4gICAgICAgIGxhcmF2ZWwoe1xuICAgICAgICAgICAgaW5wdXQ6IFtcblxuICAgICAgICAgICAgICAgIC8qKlxuICAgICAgICAgICAgICAgICAqID09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09XG4gICAgICAgICAgICAgICAgICogQ29uZmlnIGltYWdlcyBGaWxlc1xuICAgICAgICAgICAgICAgICAqID09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PVxuICAgICAgICAgICAgICAgICAqL1xuICAgICAgICAgICAgICAgIFwicmVzb3VyY2VzL2pzL2FwcHMvbWFpbGJveC5qc1wiLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy9tYWlsYm94LWN1c3RvbS5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9sYXJhdmVsLWFwcC5qcycsXG4ncmVzb3VyY2VzL3Njc3MvYXV0aC5zY3NzJyxcbidyZXNvdXJjZXMvanMvZGFzaGJvYXJkL2FuYWx5dGljcy5qcycsXG4gICAgICAgICAgICAgICAgLyoqXG4gICAgICAgICAgICAgICAgICogPT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT1cbiAgICAgICAgICAgICAgICAgKiBQcm9qZWN0IEJhc2UgSmF2YXNjcmlwdCBGaWxlc1xuICAgICAgICAgICAgICAgICAqID09PT09PT09PT09PT09PT09PT09PT09PT09PT09PT09PVxuICAgICAgICAgICAgICAgICAqL1xuXG4gICAgICAgICAgICAgICAgLy8gJ3Jlc291cmNlcy9nbG9iYWwtcGx1Z2lucy9ib290c3RyYXAvanMvYm9vdHN0cmFwLmJ1bmRsZS5taW4uanMnLFxuICAgICAgICAgICAgICAgIC8vICdyZXNvdXJjZXMvZ2xvYmFsLXBsdWdpbnMvcGVyZmVjdC1zY3JvbGxiYXIvcGVyZmVjdC1zY3JvbGxiYXIubWluLmpzJyxcbiAgICAgICAgICAgICAgICAvLyAncmVzb3VyY2VzL2dsb2JhbC1wbHVnaW5zL21vdXNldHJhcC9tb3VzZXRyYXAubWluLmpzJyxcbiAgICAgICAgICAgICAgICAvLyAncmVzb3VyY2VzL2dsb2JhbC1wbHVnaW5zL3dhdmVzL3dhdmVzLm1pbi5qcycsXG5cbiAgICAgICAgICAgICAgICAvKipcbiAgICAgICAgICAgICAgICAgKiA9PT09PT09PT09PT09PT09PT09PT09PVxuICAgICAgICAgICAgICAgICAqIEFzc2V0cyBGaWxlc1xuICAgICAgICAgICAgICAgICAqID09PT09PT09PT09PT09PT09PT09PT09XG4gICAgICAgICAgICAgICAgICovXG5cbiAgICAgICAgICAgICAgICAvLyBMb2FkZXJcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2xheW91dHMvaG9yaXpvbnRhbC1saWdodC1tZW51L2xvYWRlci5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBTdHJ1Y3R1cmVcblxuICAgICAgICAgICAgICAgIC8vIEhvcml6b250YWwgTGlnaHQgTWVudVxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9sYXlvdXRzL2hvcml6b250YWwtbGlnaHQtbWVudS9saWdodC9zdHJ1Y3R1cmUuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xheW91dHMvaG9yaXpvbnRhbC1saWdodC1tZW51L2Rhcmsvc3RydWN0dXJlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9sYXlvdXRzL2hvcml6b250YWwtbGlnaHQtbWVudS9saWdodC9sb2FkZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xheW91dHMvaG9yaXpvbnRhbC1saWdodC1tZW51L2RhcmsvbG9hZGVyLnNjc3MnLFxuXG5cbiAgICAgICAgICAgICAgICAvLyBNYWluXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9tYWluLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9tYWluLnNjc3MnLFxuXG4gICAgICAgICAgICAgICAgLy8gU2Vjb25kYXJ5IEZpbGVzXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9zY3JvbGxzcHlOYXYuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jdXN0b20uc2NzcycsXG5cbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvc2Nyb2xsc3B5TmF2LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9jdXN0b20uc2NzcycsXG5cbiAgICAgICAgICAgICAgICAvLyBBc3NldHMgRmlsZXNcblxuICAgICAgICAgICAgICAgIC8qKlxuICAgICAgICAgICAgICAgICAqIExpZ2h0XG4gICAgICAgICAgICAgICAgICovXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2Fzc2V0cy9jdXN0b20vZGVzaWduLWRldGFpbHMuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2N1c3RvbS1kZXNpZ24tZGV0YWlscy5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2Fzc2V0cy9jdXN0b20vcGVybWlzc2lvbnMtY3VzdG9tLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy9wZXJtaXNzaW9ucy1jdXN0b20uanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9hc3NldHMvY3VzdG9tL29yZGVyLWRldGFpbHMuc2NzcycsXG5cbiAgICAgICAgICAgICAgICAvLyAtLS0gQXBwc1xuICAgICAgICAgICAgICAgIFwicmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL3BhZ2VzL2N1c3RvbWVyLWxpc3Quc2Nzc1wiLFxuXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL2Jsb2ctY3JlYXRlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy9ibG9nLXBvc3Quc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL2NoYXQuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL2NvbnRhY3RzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy9lY29tbWVyY2UtY3JlYXRlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy9lY29tbWVyY2UtZGV0YWlscy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2FwcHMvaW52b2ljZS1hZGQuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL2ludm9pY2UtZWRpdC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2FwcHMvaW52b2ljZS1saXN0LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy9pbnZvaWNlLXByZXZpZXcuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL21haWxib3guc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9hcHBzL25vdGVzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy9zY3J1bWJvYXJkLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXBwcy90b2RvbGlzdC5zY3NzJyxcblxuICAgICAgICAgICAgICAgIC8vIC0tLSBBdXRoZW50aWNhdGlvblxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvYXV0aGVudGljYXRpb24vYXV0aC1ib3hlZC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2F1dGhlbnRpY2F0aW9uL2F1dGgtY292ZXIuc2NzcycsXG5cblxuICAgICAgICAgICAgICAgIC8vIC0tLSBDb21wb25lbmV0c1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvY29tcG9uZW50cy9hY2NvcmRpb25zLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvY29tcG9uZW50cy9jYXJvdXNlbC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2NvbXBvbmVudHMvZmxhZ3Muc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jb21wb25lbnRzL2ZvbnQtaWNvbnMuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jb21wb25lbnRzL2xpc3QtZ3JvdXAuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jb21wb25lbnRzL21lZGlhX29iamVjdC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2NvbXBvbmVudHMvbW9kYWwuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jb21wb25lbnRzL3RhYnMuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9jb21wb25lbnRzL3RpbWVsaW5lLnNjc3MnLFxuXG4gICAgICAgICAgICAgICAgLy8gLS0tIERhc2hiYW9yZFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvZGFzaGJvYXJkL2Rhc2hfMS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2Rhc2hib2FyZC9kYXNoXzIuc2NzcycsXG5cbiAgICAgICAgICAgICAgICAvLyAtLS0gRWxlbWVudHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2VsZW1lbnRzL2FsZXJ0LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvZWxlbWVudHMvY29sb3JfbGlicmFyeS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2VsZW1lbnRzL2N1c3RvbS1wYWdpbmF0aW9uLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvZWxlbWVudHMvY3VzdG9tLXRyZWVfdmlldy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2VsZW1lbnRzL2N1c3RvbS10eXBvZ3JhcGh5LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvZWxlbWVudHMvaW5mb2JveC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2VsZW1lbnRzL3BvcG92ZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9lbGVtZW50cy9zZWFyY2guc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9lbGVtZW50cy90b29sdGlwLnNjc3MnLFxuXG5cbiAgICAgICAgICAgICAgICAvLyAtLS0gRm9ybXNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL2Zvcm1zL3N3aXRjaGVzLnNjc3MnLFxuXG4gICAgICAgICAgICAgICAgLy8gLS0tIFBhZ2VzXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9wYWdlcy9jb250YWN0X3VzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvcGFnZXMvZmFxLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9hc3NldHMvcGFnZXMva25vd2xlZGdlX2Jhc2Uuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L2Fzc2V0cy9wYWdlcy9lcnJvci9lcnJvci5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL3BhZ2VzL2Vycm9yL3N0eWxlLW1haW50YW5lbmNlLnNjc3MnLFxuXG5cbiAgICAgICAgICAgICAgICAvLyAtLS0gVXNlcnNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL3VzZXJzL2FjY291bnQtc2V0dGluZy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL3VzZXJzL3VzZXItcHJvZmlsZS5zY3NzJyxcblxuXG4gICAgICAgICAgICAgICAgLy8gLS0tIFdpZGdldHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvYXNzZXRzL3dpZGdldHMvbW9kdWxlcy13aWRnZXRzLnNjc3MnLFxuXG4gICAgICAgICAgICAgICAgLyoqXG4gICAgICAgICAgICAgICAgICogRGFya1xuICAgICAgICAgICAgICAgICAqL1xuXG4gICAgICAgICAgICAgICAgLy8gLS0tIEFwcHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy9ibG9nLWNyZWF0ZS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy9ibG9nLXBvc3Quc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2FwcHMvY2hhdC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy9jb250YWN0cy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy9lY29tbWVyY2UtY3JlYXRlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hcHBzL2Vjb21tZXJjZS1kZXRhaWxzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hcHBzL2ludm9pY2UtYWRkLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hcHBzL2ludm9pY2UtZWRpdC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy9pbnZvaWNlLWxpc3Quc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2FwcHMvaW52b2ljZS1wcmV2aWV3LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hcHBzL21haWxib3guc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2FwcHMvbm90ZXMuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2FwcHMvc2NydW1ib2FyZC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvYXBwcy90b2RvbGlzdC5zY3NzJyxcblxuICAgICAgICAgICAgICAgIC8vIC0tLSBBdXRoZW50aWNhdGlvblxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hdXRoZW50aWNhdGlvbi9hdXRoLWJveGVkLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9hdXRoZW50aWNhdGlvbi9hdXRoLWNvdmVyLnNjc3MnLFxuXG5cbiAgICAgICAgICAgICAgICAvLyAtLS0gQ29tcG9uZW5ldHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvY29tcG9uZW50cy9hY2NvcmRpb25zLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9jb21wb25lbnRzL2Nhcm91c2VsLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9jb21wb25lbnRzL2ZsYWdzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9jb21wb25lbnRzL2ZvbnQtaWNvbnMuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2NvbXBvbmVudHMvbGlzdC1ncm91cC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvY29tcG9uZW50cy9tZWRpYV9vYmplY3Quc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2NvbXBvbmVudHMvbW9kYWwuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2NvbXBvbmVudHMvdGFicy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvY29tcG9uZW50cy90aW1lbGluZS5zY3NzJyxcblxuICAgICAgICAgICAgICAgIC8vIC0tLSBEYXNoYmFvcmRcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvZGFzaGJvYXJkL2Rhc2hfMS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvZGFzaGJvYXJkL2Rhc2hfMi5zY3NzJyxcblxuICAgICAgICAgICAgICAgIC8vIC0tLSBFbGVtZW50c1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9lbGVtZW50cy9hbGVydC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvZWxlbWVudHMvY29sb3JfbGlicmFyeS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvZWxlbWVudHMvY3VzdG9tLXBhZ2luYXRpb24uc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2VsZW1lbnRzL2N1c3RvbS10cmVlX3ZpZXcuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2VsZW1lbnRzL2N1c3RvbS10eXBvZ3JhcGh5LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9lbGVtZW50cy9pbmZvYm94LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9lbGVtZW50cy9wb3BvdmVyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9lbGVtZW50cy9zZWFyY2guc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL2VsZW1lbnRzL3Rvb2x0aXAuc2NzcycsXG5cblxuICAgICAgICAgICAgICAgIC8vIC0tLSBGb3Jtc1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9mb3Jtcy9zd2l0Y2hlcy5zY3NzJyxcblxuICAgICAgICAgICAgICAgIC8vIC0tLSBQYWdlc1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9wYWdlcy9jb250YWN0X3VzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9wYWdlcy9mYXEuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL3BhZ2VzL2tub3dsZWRnZV9iYXNlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy9wYWdlcy9lcnJvci9lcnJvci5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvcGFnZXMvZXJyb3Ivc3R5bGUtbWFpbnRhbmVuY2Uuc2NzcycsXG5cblxuICAgICAgICAgICAgICAgIC8vIC0tLSBVc2Vyc1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL2Fzc2V0cy91c2Vycy9hY2NvdW50LXNldHRpbmcuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvYXNzZXRzL3VzZXJzL3VzZXItcHJvZmlsZS5zY3NzJyxcblxuXG4gICAgICAgICAgICAgICAgLy8gLS0tIFdpZGdldHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9hc3NldHMvd2lkZ2V0cy9tb2R1bGVzLXdpZGdldHMuc2NzcycsXG5cbiAgICAgICAgICAgICAgICAvKipcbiAgICAgICAgICAgICAgICAgKiA9PT09PT09PT09PT09PT09PT09PT09PVxuICAgICAgICAgICAgICAgICAqIEFzc2V0cyBKUyBGaWxlc1xuICAgICAgICAgICAgICAgICAqID09PT09PT09PT09PT09PT09PT09PT09XG4gICAgICAgICAgICAgICAgICovXG5cbiAgICAgICAgICAgICAgICAvLyBPdXRlciBGaWxlc1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvY3VzdG9tLmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL3Njcm9sbHNweU5hdi5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBBUFBTXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2Jsb2ctY3JlYXRlLmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2FwcHMvY2hhdC5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2NvbnRhY3QuanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy9lY29tbWVyY2UtY3JlYXRlLmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2FwcHMvZWNvbW1lcmNlLWRldGFpbHMuanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy9pbnZvaWNlLWFkZC5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2ludm9pY2UtZWRpdC5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2ludm9pY2UtbGlzdC5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL2ludm9pY2UtcHJldmlldy5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL21haWxib3guanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy9ub3Rlcy5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hcHBzL3NjcnVtYm9hcmQuanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvYXBwcy90b2RvTGlzdC5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBBdXRoXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hdXRoZW50aWNhdGlvbi9hdXRoLWNvdmVyLmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2F1dGhlbnRpY2F0aW9uL2Zvcm0tMi5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9hdXRoZW50aWNhdGlvbi8yLVN0ZXAtVmVyaWZpY2F0aW9uLmpzJyxcblxuICAgICAgICAgICAgICAgIC8vIENvbXBvbmVudHNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2NvbXBvbmVudHMvbm90aWZpY2F0aW9uL2N1c3RvbS1zbmFja2Jhci5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9jb21wb25lbnRzL2N1c3RvbS1jYXJvdXNlbC5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBEYXNoYm9hcmRcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2Rhc2hib2FyZC9kYXNoXzEuanMnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvZGFzaGJvYXJkL2Rhc2hfMi5qcycsXG5cblxuICAgICAgICAgICAgICAgIC8vIEVsZW1lbnRzXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9lbGVtZW50cy9wb3BvdmVycy5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9lbGVtZW50cy9jdXN0b20tc2VhcmNoLmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2VsZW1lbnRzL3Rvb2x0aXAuanMnLFxuXG4gICAgICAgICAgICAgICAgLy8gRm9ybXNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2Zvcm1zL2Jvb3RzdHJhcF92YWxpZGF0aW9uL2JzX3ZhbGlkYXRpb25fc2NyaXB0LmpzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL2Zvcm1zL2N1c3RvbS1jbGlwYm9hcmQuanMnLFxuXG4gICAgICAgICAgICAgICAgLy8gUGFnZXNcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL3BhZ2VzL2ZhcS5qcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9qcy9wYWdlcy9rbm93bGVkZ2UtYmFzZS5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBVc2Vyc1xuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvdXNlcnMvYWNjb3VudC1zZXR0aW5ncy5qcycsXG5cbiAgICAgICAgICAgICAgICAvLyBXaWRnZXRcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL2pzL3dpZGdldHMvbW9kdWxlcy13aWRnZXRzLmpzJyxcblxuXG4gICAgICAgICAgICAgICAgLyoqXG4gICAgICAgICAgICAgICAgICogPT09PT09PT09PT09PT09PT09PT09PT1cbiAgICAgICAgICAgICAgICAgKiBQbHVnaW5zIEZpbGVzXG4gICAgICAgICAgICAgICAgICogPT09PT09PT09PT09PT09PT09PT09PT1cbiAgICAgICAgICAgICAgICAgKi9cblxuICAgICAgICAgICAgICAgIC8qKlxuICAgICAgICAgICAgICAgICAqIExpZ2h0XG4gICAgICAgICAgICAgICAgICovXG5cbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvcGx1Z2lucy9hcGV4L2N1c3RvbS1hcGV4Y2hhcnRzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2F1dG9jb21wbGV0ZS9jc3MvY3VzdG9tLWF1dG9Db21wbGV0ZS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvcGx1Z2lucy9ib290c3RyYXAtcmFuZ2UtU2xpZGVyL2Jvb3RzdHJhcC1zbGlkZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvYm9vdHN0cmFwLXRvdWNoc3Bpbi9jdXN0b20tanF1ZXJ5LmJvb3RzdHJhcC10b3VjaHNwaW4ubWluLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2NsaXBib2FyZC9jdXN0b20tY2xpcGJvYXJkLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2RyYWctYW5kLWRyb3AvZHJhZ3VsYS9leGFtcGxlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2VkaXRvcnMvbWFya2Rvd24vc2ltcGxlbWRlLm1pbi5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvcGx1Z2lucy9lZGl0b3JzL3F1aWxsL3F1aWxsLnNub3cuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvZmlsZXBvbmQvY3VzdG9tLWZpbGVwb25kLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2ZsYXRwaWNrci9jdXN0b20tZmxhdHBpY2tyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2Z1bGxjYWxlbmRhci9jdXN0b20tZnVsbGNhbGVuZGFyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL2xvYWRlcnMvY3VzdG9tLWxvYWRlci5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvcGx1Z2lucy9ub3RpZmljYXRpb24vc25hY2tiYXIvY3VzdG9tLXNuYWNrYmFyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL25vVWlTbGlkZXIvY3VzdG9tLW5vdWlTbGlkZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvcGVyZmVjdC1zY3JvbGxiYXIvcGVyZmVjdC1zY3JvbGxiYXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvcHJpY2luZy10YWJsZS9jc3MvY29tcG9uZW50LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL3NwbGlkZS9jdXN0b20tc3BsaWRlLm1pbi5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvbGlnaHQvcGx1Z2lucy9zdGVwcGVyL2N1c3RvbS1ic1N0ZXBwZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvc3dlZXRhbGVydHMyL2N1c3RvbS1zd2VldGFsZXJ0LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL3RhYmxlL2RhdGF0YWJsZS9kdC1nbG9iYWxfc3R5bGUuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvdGFibGUvZGF0YXRhYmxlL2N1c3RvbV9kdF9jdXN0b20uc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2xpZ2h0L3BsdWdpbnMvdGFibGUvZGF0YXRhYmxlL2N1c3RvbV9kdF9taXNjZWxsYW5lb3VzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL3RhZ2lmeS9jdXN0b20tdGFnaWZ5LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9saWdodC9wbHVnaW5zL3RvbVNlbGVjdC9jdXN0b20tdG9tU2VsZWN0LnNjc3MnLFxuXG4gICAgICAgICAgICAgICAgLyoqXG4gICAgICAgICAgICAgICAgICogRGFya1xuICAgICAgICAgICAgICAgICAqL1xuXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvcGx1Z2lucy9hcGV4L2N1c3RvbS1hcGV4Y2hhcnRzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvYXV0b2NvbXBsZXRlL2Nzcy9jdXN0b20tYXV0b0NvbXBsZXRlLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvYm9vdHN0cmFwLXJhbmdlLVNsaWRlci9ib290c3RyYXAtc2xpZGVyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvYm9vdHN0cmFwLXRvdWNoc3Bpbi9jdXN0b20tanF1ZXJ5LmJvb3RzdHJhcC10b3VjaHNwaW4ubWluLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvY2xpcGJvYXJkL2N1c3RvbS1jbGlwYm9hcmQuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvcGx1Z2lucy9kcmFnLWFuZC1kcm9wL2RyYWd1bGEvZXhhbXBsZS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL2VkaXRvcnMvbWFya2Rvd24vc2ltcGxlbWRlLm1pbi5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL2VkaXRvcnMvcXVpbGwvcXVpbGwuc25vdy5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL2ZpbGVwb25kL2N1c3RvbS1maWxlcG9uZC5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL2ZsYXRwaWNrci9jdXN0b20tZmxhdHBpY2tyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvZnVsbGNhbGVuZGFyL2N1c3RvbS1mdWxsY2FsZW5kYXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvcGx1Z2lucy9sb2FkZXJzL2N1c3RvbS1sb2FkZXIuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvcGx1Z2lucy9ub3RpZmljYXRpb24vc25hY2tiYXIvY3VzdG9tLXNuYWNrYmFyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvbm9VaVNsaWRlci9jdXN0b20tbm91aVNsaWRlci5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL3BlcmZlY3Qtc2Nyb2xsYmFyL3BlcmZlY3Qtc2Nyb2xsYmFyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvcHJpY2luZy10YWJsZS9jc3MvY29tcG9uZW50LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvc3BsaWRlL2N1c3RvbS1zcGxpZGUubWluLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvc3RlcHBlci9jdXN0b20tYnNTdGVwcGVyLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvc3dlZXRhbGVydHMyL2N1c3RvbS1zd2VldGFsZXJ0LnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvdGFibGUvZGF0YXRhYmxlL2R0LWdsb2JhbF9zdHlsZS5zY3NzJyxcbiAgICAgICAgICAgICAgICAncmVzb3VyY2VzL3Njc3MvZGFyay9wbHVnaW5zL3RhYmxlL2RhdGF0YWJsZS9jdXN0b21fZHRfY3VzdG9tLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvdGFibGUvZGF0YXRhYmxlL2N1c3RvbV9kdF9taXNjZWxsYW5lb3VzLnNjc3MnLFxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvc2Nzcy9kYXJrL3BsdWdpbnMvdGFnaWZ5L2N1c3RvbS10YWdpZnkuc2NzcycsXG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9zY3NzL2RhcmsvcGx1Z2lucy90b21TZWxlY3QvY3VzdG9tLXRvbVNlbGVjdC5zY3NzJyxcblxuICAgICAgICAgICAgICAgICdyZXNvdXJjZXMvanMvc2Nyb2xsc3B5TmF2LmpzJyxcblxuICAgICAgICAgICAgICAgIC8vIFx1MDYyQVx1MDYzNFx1MDYzQVx1MDY0QVx1MDY0NCBcdTA2NDVcdTA2NDRcdTA2NDEgXHUwNjI3XHUwNjQ0XHUwNjQwIEpTIFx1MDYyN1x1MDY0NFx1MDYyRVx1MDYyN1x1MDYzNSBcdTA2MjhcdTA2MjdcdTA2NDRcdTA2NDJcdTA2MjdcdTA2MjZcdTA2NDVcdTA2MjkgXHUwNjI3XHUwNjQ0XHUwNjIzXHUwNjQxXHUwNjQyXHUwNjRBXHUwNjI5XG4gICAgICAgICAgICAgICAgJ3Jlc291cmNlcy9sYXlvdXRzL2hvcml6b250YWwtbGlnaHQtbWVudS9hcHAuanMnLFxuXG4gICAgICAgICAgICBdLFxuICAgICAgICAgICAgcmVmcmVzaDogdHJ1ZSxcbiAgICAgICAgfSksXG4gICAgXSxcbn0pO1xuIl0sCiAgIm1hcHBpbmdzIjogIjtBQUErUixTQUFTLG9CQUFvQjtBQUM1VCxPQUFPLGFBQWE7QUFFcEIsSUFBTyxzQkFBUSxhQUFhO0FBQUEsRUFDeEIsU0FBUztBQUFBLElBQ0wsUUFBUTtBQUFBLE1BQ0osT0FBTztBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQSxRQU9IO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNoQjtBQUFBLFFBQ0E7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQSxRQW1CZ0I7QUFBQTtBQUFBO0FBQUEsUUFLQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBO0FBQUEsUUFJQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUEsUUFFQTtBQUFBLFFBQ0E7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBLFFBT0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFFQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUlBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBSUE7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUlBO0FBQUEsUUFDQTtBQUFBO0FBQUEsUUFJQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUEsUUFPQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUlBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBSUE7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUlBO0FBQUEsUUFDQTtBQUFBO0FBQUEsUUFJQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBLFFBU0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBO0FBQUEsUUFJQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQSxRQUdBO0FBQUEsUUFDQTtBQUFBO0FBQUEsUUFHQTtBQUFBLFFBQ0E7QUFBQTtBQUFBLFFBR0E7QUFBQTtBQUFBLFFBR0E7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFBQTtBQUFBO0FBQUEsUUFhQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUE7QUFBQTtBQUFBO0FBQUEsUUFNQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBO0FBQUEsUUFFQTtBQUFBO0FBQUEsUUFHQTtBQUFBLE1BRUo7QUFBQSxNQUNBLFNBQVM7QUFBQSxJQUNiLENBQUM7QUFBQSxFQUNMO0FBQ0osQ0FBQzsiLAogICJuYW1lcyI6IFtdCn0K
