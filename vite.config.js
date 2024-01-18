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
     /*   {
          path: '/apps/watermark/index',
          name: 'apps-watermark-list',
          component: '/resources/js/pages/apps/watermark/index.vue',
          breadcrumb: [
            {
              title: 'СПТ',
              name: 'testresults',

            },
            { title: 'Watermarks' }
          ]

        },*/
        {
          path: '/apps/usertypes/index',
          name: 'apps-usertypes-list',
          component: '/resources/js/pages/apps/guides/index.vue',
          meta: {
            guideName: 'UserType',
            url: '/apps/usertypes/list',
            ind: 'spt_users_type_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Уровни доступа' }
            ]

          },

        },
        {
          path: '/apps/userposts/index',
          name: 'apps-userposts-list',
          component: '/resources/js/pages/apps/guides/index.vue',
          //component: '/resources/js/pages/apps/userposts/index.vue',
          meta: {
            guideName: 'UserPost',
            url: '/apps/userposts/list',
            ind: 'spt_doljn_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Должности' }
            ]
          },

        },
        {
          path: '/apps/scales/index',
          name: 'apps-scales-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprScales',
            url: '/apps/scales/list',
            ind: 'spt_scale_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Шкалы' }
            ]
          },

        },
        {
          path: '/apps/questions/index',
          name: 'apps-questions-list',
          //  component: '/resources/js/pages/apps/questions/index.vue',
          component: '/resources/js/pages/apps/guides/index.vue',
          meta: {
            guideName: 'SprQuestions',
            url: '/apps/spr_questions/list',
            ind: 'spt_q_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Вопросы' }
            ]
          },

        },
        {
          path: '/apps/user_oo/index',
          name: 'apps-user-oo-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprUser_oo',
            url: '/apps/user_oo/list',
            ind: 'spt_users_oo_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Доступ пользователей' }
            ]
          },

        },
        {
          path: '/apps/access/index',
          name: 'apps-access-list',
          component: '/resources/js/pages/apps/accessrequests/index.vue',

          meta: {
            guideName: 'SprUser_access',
            url: '/apps/access/Requestlist',
            ind: 'spt_access_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Заявки на доступ' }
            ],
            action: 'manage',
            subject: 'requests',
          },

        },


        {
          path: '/apps/users/index',
          name: 'apps-users-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprUsers_list',
            url: '/apps/spr_users/list',
            ind: 'spt_user_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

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
              breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Сервисные функции' }
            ]
          },

        },


        {
          path: '/apps/oo/index',
          name: 'apps-oo-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprOO_list',
            url: '/apps/oo_info/oolistspr',  ///apps/spr_oo/list   /apps/oo_info/oolist
            ind: 'msk_oo_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Справочник ОО' }
            ]
          },

        },


        {
          path: '/apps/stans/index',
          name: 'apps-stans-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprStans',
            url: '/apps/stans/list',
            ind: 'spt_stan_id',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'СТЭНы' }
            ]
          },

        },
        {
          path: '/apps/logs/index',
          name: 'apps-logs-list',
          component: '/resources/js/pages/apps/guides/index.vue',

          meta: {
            guideName: 'SprLogs',
            url: '/apps/login/log',
            ind: 'id_login',
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Лог Авторизации' }
            ]
          },

        },


        {
          path: '/apps/instructions/index',
          name: 'apps-instructions-show',
          component: '/resources/js/pages/apps/instructions/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Инструкции' }
            ]
          },

        },

        {
          path: '/apps/navigator/index',
          name: 'navigator',
          component: '/resources/js/pages/apps/navigator/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Навигатор' }
            ],
            action: 'manage',
            subject: 'profilact',
          },
        },

        {
          path: '/apps/navigator/calendar',
          name: 'calendar',
          component: '/resources/js/pages/apps/navigator/calendar.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Календарь' }
            ],
            action: 'manage',
            subject: 'all',
          },
        },



        {
          path: '/apps/selfhealth/index',
          name: 'selfhealth',
          component: '/resources/js/pages/apps/selfhealth/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Самообследование' }
            ],
            action: 'manage',
            subject: 'profilact',
          },
        },


        {
          path: '/apps/profilactmonitoring/index',
          name: 'profilactmonitoring',
          component: '/resources/js/pages/apps/profilactmonitoring/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Профилактика' },
              { title: 'Мониторинг' }
            ],
            action: 'manage',
            subject: 'profilact',
          },
        },

        {
          path: '/apps/selfmonitoring/index',
          name: 'selfmonitoring',
          component: '/resources/js/pages/apps/selfmonitoring/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Профилактика' },
              { title: 'Мониторинг' }
            ],
            action: 'manage',
            subject: 'selfmonitoring',
          },
        },

        {
          path: '/apps/totalanalytic/index',
          name: 'totalanalytic',
          component: '/resources/js/pages/apps/totalanalytic/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Самообаледование' },
              { title: 'Общая аналитика' }
            ],
            action: 'manage',
            subject: 'selfmonitoring',
          },
        },



        {
          path: '/apps/navigator/theme/:themeid',
          name: 'navigatortheme',
          component: '/resources/js/pages/apps/navigator/theme.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',
              },
              {
                title: 'Навигатор',
                name: 'navigator',
              },
              {
                title: 'Тема',
              }
            ],
            action: 'manage',
            subject: 'spt',
          },
        },




        {
          path: '/apps/testresults',
          name: 'testresults',
          component: '/resources/js/pages/apps/testresults/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Тестирование' }
            ],
              action: 'manage',
              subject: 'spt',
          },
        },

        {
          path: '/apps/fullreport',
          name: 'fullreport',
          component: '/resources/js/pages/apps/fullreport/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Итоговый отчет' }
            ],
              action: 'manage',
              subject: 'fullreport',
          },
        },

        {
          path: '/apps/scoolreport',
          name: 'scoolreport',
          component: '/resources/js/pages/apps/fullreport/scool.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Общая аналитика' }
            ],
              action: 'manage',
              subject: 'scoolreport',
          },
        },


        {
          path: '/apps/sptchecklist',
          name: 'sptchecklist',
          component: '/resources/js/pages/apps/sptCheckList/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Чек лист' }
            ],
              action: 'manage',
              subject: 'spt',
          },
        },



        {
          path: '/apps/testresults/klass/:klassid/:rez_type',
          name: 'klasscard',
          component: '/resources/js/pages/apps/testresults/klasscard.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',
              },
              {
                title: 'Тестирование',
                name: 'testresults',
              },
              {
                title: 'Карточка класса/группы',
              }
            ],
            action: 'manage',
            subject: 'spt',
          },
        },


        {
          path: '/apps/testresults/blank/:personid',
          name: 'blank',
          component: '/resources/js/pages/apps/testresults/blank.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',
              },
              {
                title: 'Тестирование',
                name: 'testresults',
              },
              {
                title: 'Бланковый метод',
              }
            ],
            action: 'manage',
            subject: 'spt',
          },
        },



        {
          path: '/apps/testresults/person/:personid',
          name: 'personrezult',
          component: '/resources/js/pages/apps/testresults/personrezult.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',
              },
              {
                title: 'Тестирование',
                name: 'testresults',
              },
              {
                title: 'Персональный результат',
              }

            ],
            action: 'manage',
            subject: 'sptplus',
          },
        },


        {
          path: '/apps/testresults/results/:klassid',
          name: 'klassresult',
          component: '/resources/js/pages/apps/testresults/results.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',
              },
              {
                title: 'Тестирование',
                name: 'testresults',
              },
              {
                title: 'Результат по классу',
              }

            ],
            action: 'manage',
            subject: 'sptplus',
          },
        },


        {
          path: '/apps/monitoring',
          name: 'apps-monitoring-show',
          component: '/resources/js/pages/apps/monitoring/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Мониторинг' }
            ],
            action: 'manage',
            subject: 'spt',
          },
        },


        {
          path: '/apps/waste/user',
          name: 'wasteuser',
          component: '/resources/js/pages/apps/waste/indexuser.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Чек лист',
                name: 'wasteuser',

              },
   
              { title: 'Сточные воды' }
            ],
            action: 'manage',
            subject: 'waste',
          },
        },

        {
          path: '/apps/waste/admin',
          name: 'wasteadmin',
          component: '/resources/js/pages/apps/waste/indexadmin.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Чек лист',
                name: 'wasteadmin',

              },
   
              { title: 'Сточные воды' }
            ],
            action: 'manage',
            subject: 'wasteadmin',
          },
        },



        {
          path: '/apps/pmo/monitoring',
          name: 'pmomonitoring',
          component: '/resources/js/pages/apps/pmo/monitoring/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Календарь',
                name: 'pmomonitoring',

              },
   
              { title: 'Профилактический медицинский осмотр' }
            ],
            action: 'manage',
            subject: 'pmo',
          },
        },


        {
          path: '/apps/pmo/analityc',
          name: 'pmoanalityc',
          component: '/resources/js/pages/apps/pmo/analityc/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Профилактический медицинский осмотр',

              },
              { 
                title: 'Общая аналитика',
                name: 'pmoanalityc',
              }
            ],
              action: 'manage',
              subject: 'all',
          },
        },



        {
          path: '/apps/pmo/inspection',
          name: 'pmoinspection',
          component: '/resources/js/pages/apps/pmo/inspection/index.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Осмотр',
                name: 'pmoinspection',

              },
   
              { title: 'Профилактический медицинский осмотр' }
            ],
            action: 'manage',
            subject: 'pmo',
          },
        },

        {
          path: '/apps/pmo/inspection/:klassid',
          name: 'pmoklasscard',
          component: '/resources/js/pages/apps/pmo/inspection/klasscard.vue',
          meta: {
            breadcrumb: [
              {
                title: 'Осмотр',
                name: 'pmoinspection',
              },
              {
                title: 'Карточка класса/группы',
              }
            ],
            action: 'manage',
            subject: 'pmo',
          },
        },



        ///////////////////////////////////////////////////////процесс тестирования
        {
          path: '/apps/testing/profile/:kod',
          name: 'profile',
          component: '/resources/js/pages/apps/testing/profile.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
          },

        },


        {
          path: '/apps/testing/testing/:kod',
          name: 'testing',
          component: '/resources/js/pages/apps/testing/testing.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
          },

        },


        {
          path: '/apps/testing/instruction/:kod',
          name: 'instruction',
          component: '/resources/js/pages/apps/testing/instruction.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
          },

        },
        ///////////////////////////////////////////////////////////////////////////


        {
          path: '/apps/service/instructions/show',
          name: 'instructions-ro',
          component: '/resources/js/pages/apps/instructionsRO/index.vue',

          meta: {
              breadcrumb: [
              {
                title: 'СПТ',
                name: 'testresults',

              },
              { title: 'Инструкции' }
            ],
            action: 'manage',
            subject: 'instruction',
          },

        },


        {
          path: '/',
          name: 'home',
          component: '/resources/js/pages/home.vue',
          meta: {
            action: 'read',
            subject: 'Testing',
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



        // Email label
        {
          path: '/apps/email/label/:label',
          name: 'apps-email-label',
          component: '/resources/js/pages/apps/email/index.vue',
          meta: {
            // contentClass: 'email-application',
            navActiveLink: 'apps-email',
            layoutWrapperClasses: 'layout-content-height-fixed',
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
