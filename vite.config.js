import { fileURLToPath } from 'url'
import VueI18n from '@intlify/vite-plugin-vue-i18n'
import vue from '@vitejs/plugin-vue'
import vueJsx from '@vitejs/plugin-vue-jsx'
import AutoImport from 'unplugin-auto-import/vite'
import Components from 'unplugin-vue-components/vite'
import DefineOptions from 'unplugin-vue-define-options/vite'
import { defineConfig } from 'vite'
import Pages from 'vite-plugin-pages'
import Layouts from 'vite-plugin-vue-layouts'
import vuetify from 'vite-plugin-vuetify'
import laravel from 'laravel-vite-plugin'



// https://vitejs.dev/config/
export default defineConfig({
  server: {
    watch: {
      usePolling: true,
    },
    hmr: {
      // host: '127.0.0.1',
      //host: process.env.VUE_APP_HOST || '127.0.0.1',
      host: '127.0.0.1',
     // port: 5183,
      // host: process.env.VUE_APP_HOST,
    },

  },
  plugins: [
    laravel({
      input: ['resources/js/main.js'],
      refresh: true,
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
    vueJsx(),

    // https://github.com/vuetifyjs/vuetify-loader/tree/next/packages/vite-plugin
    vuetify({
      styles: {
        configFile: 'resources/styles/variables/_vuetify.scss',
      },
    }),
    Pages({
      dirs: ['./resources/js/pages'],

      // ℹ️ We need three routes using single routes so we will ignore generating route for this SFC file
      onRoutesGenerated: routes => [
        // Email filter
        {
          path: '/apps/email/:filter',
          name: 'apps-email-filter',
          component: '/resources/js/pages/apps/email/index.vue',
          meta: {
            navActiveLink: 'apps-email',
            layoutWrapperClasses: 'layout-content-height-fixed',
          },
        },



        {
          path: '/registered',
          name: 'registered',
          component: '/resources/js/pages/mailsend.vue',

          meta: {
            action: 'manage',
            subject: 'register',
          },

        },



        {
          path: '/apps/usertypes/index',
          name: 'apps-usertypes-list',
          component: '/resources/js/pages/apps/guides/index.vue',
          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'UserType',
            url: '/apps/usertypes/list',
            ind: 'spt_users_type_id',
            breadcrumb: [
              {
                title: 'СПТ',
              },
              { title: 'Уровни доступа' }
            ]

          },

        },
       


//Spr_ages_list
        {
          path: '/apps/sprages/index',
          name: 'apps-spr-ages-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_ages_list',
            url: '/apps/spr_ages_adm/list',
            ind: 'spr_ages_id',
            breadcrumb: [
              {
                title: 'Справочник',


              },
              { title: 'Возраста' }
            ]
          },

        },
        {
          path: '/apps/spreventstatus/index',
          name: 'apps-spr-event-status-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_event_status_list',
            url: '/apps/spr_event_status_adm/list',
            ind: 'spr_event_status_id',
            breadcrumb: [
              {
                title: 'Справочник',
              },
              { title: 'Статусы мероприятий' }
            ]
          },

        },
        {
          path: '/apps/participants/index',
          name: 'apps-spr-participants-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_participants_list',
            url: '/apps/spr_participants_adm/list',
            ind: 'participants_id',
            breadcrumb: [
              {
                title: 'Справочник',
              },
              { title: 'Участники' }
            ]
          },

        },
        {
          path: '/apps/partners/index',
          name: 'apps-spr-partners-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_partners_list',
            url: '/apps/spr_partners_adm/list',
            ind: 'partners_id',
            breadcrumb: [
              {
                title: 'Справочник',
              },
              { title: 'Партнеры' }
            ]
          },

        },
        {
          path: '/apps/spractiontypes/index',
          name: 'apps-spr-action-types-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_action_types_list',
            url: '/apps/spr_action_types_adm/list',
            ind: 'spr_action_types_id',
            breadcrumb: [
              {
                title: 'Справочник',


              },
              { title: 'Типы' }
            ]
          },

        },
        {
          path: '/apps/spractionforms/index',
          name: 'apps-spr-action-forms-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'Spr_action_formats_list',
            url: '/apps/spr_action_formats_adm/list',
            ind: 'spr_action_formats_id',
            breadcrumb: [
              {
                title: 'Справочник',


              },
              { title: 'Форматы' }
            ]
          },

        },


        {
          path: '/apps/users/index',
          name: 'apps-users-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'SprUsers_list',
            url: '/apps/spr_users/list',
            ind: 'spt_user_id',
            breadcrumb: [
              {
                title: 'СПТ',
              

              },
              { title: 'Список пользователей' }
            ]
          },

        },

        {
          path: '/apps/service/index',
          name: 'apps-service-functions',
          component: '/resources/js/pages/apps/service/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
              breadcrumb: [
              {
                title: 'СПТ',
          

              },
              { title: 'Сервисные функции' }
            ]
          },

        },


        {
          path: '/apps/logs/index',
          name: 'apps-logs-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            guideName: 'SprLogs',
            url: '/apps/login/log',
            ind: 'id_login',
            breadcrumb: [
              {
                title: 'СПТ',


              },
              { title: 'Лог Авторизации' }
            ]
          },

        },


        {
          path: '/apps/editevent/:event',
          name: 'editevent',
          component: '/resources/js/pages/apps/eventsadm/edit.vue',

          meta: {
            action: 'manage',
            subject: 'all',

            breadcrumb: [
              {
                title: 'Мероприятия',


              },
              { title: 'Редактировать мероприятие' }
            ]
          },

        },



        {
          path: '/apps/profile/:tab',
          name: 'profile',
          component: '/resources/js/pages/apps/profile/[tab].vue',

          meta: {
            action: 'manage',
            subject: 'all',

            breadcrumb: [
              {
                title: 'Профиль',


              },
              
            ]
          },

        },



        {
          path: '/apps/editevent/new',
          name: 'newevent',
          component: '/resources/js/pages/apps/eventsadm/edit.vue',

          meta: {
            action: 'manage',
            subject: 'all',
            newevent: true,

            breadcrumb: [
              {
                title: 'Мероприятия',


              },
              { title: 'Создать мероприятие' }
            ]
          },

        },




        {
          path: '/apps/eventslistadm',
          name: 'eventslistadm',
          component: '/resources/js/pages/apps/eventsadm/eventslistadm.vue',

          meta: {
            action: 'manage',
            subject: 'all',

            breadcrumb: [
              {
                title: 'Мероприятия',


              },
              { title: 'Редактировать мероприятие' }
            ]
          },

        },



        {
          path: '/apps/eventslistuser',
          name: 'eventslistuser',
          component: '/resources/js/pages/apps/eventsadm/eventslistuser.vue',

          meta: {
            action: 'manage',
            subject: 'all',

            breadcrumb: [
              {
                title: 'Мероприятия',


              },
              { title: 'Редактировать мероприятие' }
            ]
          },

        },




        {
          path: '/',
          name: 'home',
          component: '/resources/js/pages/home.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
            variant: 'outer',
            breadcrumb: [
              {
                title: 'Календарь мероприятий',
              },
              { title: 'Направление' }
            ]
          },

        },


        {
          path: '/event/:event',
          name: 'event',
          component: '/resources/js/pages/apps/events/event.vue',
          meta: {
            variant: 'outer',
            action: 'read',
            subject: 'Testing',
            breadcrumb: [
              {
                title: 'Спектакли',
                name: 'home',
              },
            
            ]
          },

        },



        {
          path: '/registerevent/:event',
          name: 'registerevent',
          component: '/resources/js/pages/apps/events/registerevent.vue',
          meta: {
            variant: 'outer',
            action: 'read',
            subject: 'Testing',
            breadcrumb: [
              {
                title: 'Спектакли',
                name: 'home',
              },
            
            ]
          },

        },



        {
          path: '/course',
          name: 'course',
          component: '/resources/js/pages/course.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
          },

        },

        //-----------------------------------------------------------------------------
        // new routes


        {
          path: '/apps/events/index',
          name: 'event-show',
          component: '/resources/js/pages/apps/events/index.vue',

          /*meta: {
              breadcrumb: [
              {
                title: 'СПТ',
              },
              { title: 'Сервисные функции' }
            ]
          },*/

        },


        {
          path: '/apps/calendar/index',
          name: 'calendar',
          component: '/resources/js/pages/apps/calendar/index.vue',

          meta: {
              breadcrumb: [
              {
                title: 'Календарь мероприятий',
              },
              { title: 'Направление' }
            ]
          },

        },

        ...routes,
      ],
    }),
    Layouts({
      layoutsDirs: './resources/js/layouts/',
    }),
    Components({
      dirs: ['resources/js/@core/components', 'resources/js/views/demos'],
      dts: true,
    }),
    AutoImport({
      eslintrc: {
        enabled: true,
        filepath: './.eslintrc-auto-import.json',
      },
      imports: ['vue', 'vue-router', '@vueuse/core', '@vueuse/math', 'vue-i18n', 'pinia'],
      vueTemplate: true,
    }),
    VueI18n({
      runtimeOnly: true,
      compositionOnly: true,
      include: [
        fileURLToPath(new URL('./resources/js/plugins/i18n/locales/**', import.meta.url)),
      ],
    }),
    DefineOptions(),
  ],
  define: { 'process.env': {} },
  resolve: {
    alias: {
      '@core-scss': fileURLToPath(new URL('./resources/styles/@core', import.meta.url)),
      '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
      '@themeConfig': fileURLToPath(new URL('./themeConfig.js', import.meta.url)),
      '@core': fileURLToPath(new URL('./resources/js/@core', import.meta.url)),
      '@layouts': fileURLToPath(new URL('./resources/js/@layouts', import.meta.url)),
      '@images': fileURLToPath(new URL('./resources/images/', import.meta.url)),
      '@styles': fileURLToPath(new URL('./resources/styles/', import.meta.url)),
      '@configured-variables': fileURLToPath(new URL('./resources/styles/variables/_template.scss', import.meta.url)),
      '@axios': fileURLToPath(new URL('./resources/js/plugins/axios', import.meta.url)),
      '@validators': fileURLToPath(new URL('./resources/js/@core/utils/validators', import.meta.url)),
      'apexcharts': fileURLToPath(new URL('node_modules/apexcharts-clevision', import.meta.url)),
    },
  },
  build: {
    chunkSizeWarningLimit: 5000,
    rollupOptions: {
      external: [


      ],
    },
  },
  optimizeDeps: {
    exclude: ['vuetify'],
    entries: [
      './resources/js/**/*.vue',
    ],
  },
})
