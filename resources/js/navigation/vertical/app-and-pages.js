export default [



  {
    heading: 'СПТ',
    action: "manage",
    subject: "spt"
  },
  {
    title: 'Тестирование',
    to: 'testresults',
    icon: { icon: 'iconoir:learning' },
    action: "manage",
    subject: "spt"
  },

  {
    title: 'Мониторинг',
    icon: { icon: 'eos-icons:monitoring' },
    to: 'apps-monitoring-show',
    action: "manage",
    subject: "spt"
  },

  {
    title: 'Итоговый отчет',
    icon: { icon: 'carbon:report' },
    to: 'fullreport',
    action: "manage",
    subject: "fullreport"
  },

  {
    title: 'Общая аналитика',
    icon: { icon: 'clarity:analytics-line' },
    to: 'scoolreport',
    action: "manage",
    subject: "scoolreport"
  },

  {
    title: 'Чек лист',
    icon: { icon: 'solar:checklist-linear' },
    to: 'sptchecklist',
    action: "manage",
    subject: "spt"
  },





  {
    heading: 'ПМО',
    action: "manage",
    subject: "pmo"
  },


  {
    title: 'Осмотр',
    icon: { icon: 'carbon:view' },
    to: 'pmoinspection',
    action: "manage",
    subject: "pmo"
  },


  {
    title: 'Мониторинг',
    to: 'pmomonitoring',
    icon: { icon: 'eos-icons:monitoring' },
    action: "manage",
    subject: "pmo",
  },

  {
    title: 'Общая аналитика',
    to: 'pmoanalityc',
    icon: { icon: 'clarity:analytics-line' },
    action: "manage",
    subject: "all"
  },






  {
    heading: 'Профилактика',
    action: "manage",
    subject: "profilact"
  },
  {
    title: 'Навигатор',
    to: 'navigator',
    icon: { icon: 'tabler:calendar' },
    action: "manage",
    subject: "profilact",
    children: [
      {
        title: 'Календарь',
        to: 'navigator',
        icon: { icon: 'tabler:calendar' },
        action: "manage",
        subject: "profilact",
      },

      {
        title: 'Календарь2',
        to: 'calendar',
        icon: { icon: 'tabler:calendar' },
        action: "manage",
        subject: "all",
      },

      {
        title: 'Мониторинг',
        to: 'profilactmonitoring',
        icon: { icon: 'carbon:cloud-monitoring' },
        action: "manage",
        subject: "profilact"
      },

    ]
  },


  {
    title: 'Самообследование',
    to: 'selfhealth',
    icon: { icon: 'solar:health-line-duotone' },
    action: "manage",
    subject: "profilact",
    children: [
      {
        title: 'Самообследование',
        to: 'selfhealth',
        icon: { icon: 'solar:health-line-duotone' },
        action: "manage",
        subject: "profilact",
      },

      {
        title: 'Мониторинг',
        to: 'selfmonitoring',
        icon: { icon: 'carbon:cloud-monitoring' },
        action: "manage",
        subject: "selfmonitoring"
      },
    ]
  },

  {
    title: 'Общая аналитика',
    to: 'totalanalytic',
    icon: { icon: 'clarity:analytics-line' },
    action: "manage",
    subject: "selfmonitoring"
  },






  {
    heading: 'Сточные воды',
    action: "manage",
    subject: "waste"
  },

  {
    title: 'Чек лист',
    to: 'wasteadmin',
    icon: { icon: 'game-icons:nuclear-waste' },
    action: "manage",
    subject: "wasteadmin"
  },

  {
    title: 'Чек лист',
    to: 'wasteuser',
    icon: { icon: 'game-icons:lead-pipe' },
    action: "manage",
    subject: "waste"
  },



  {
    heading: 'Инструкции',
    action: "manage",
    subject: "instruction"
  },
  {
    title: 'Инструкции',
    to: 'instructions-ro',
    icon: { icon: 'icon-park-outline:instruction' },
    action: "manage",
    subject: "instruction"
  },

  /*
  { heading: 'Apps & Pages' },
  {
    title: 'Watermarks',
    icon: { icon: 'tabler-mail' },
    to: 'apps-watermark-list',
 
  },
*/

  {
    heading: 'Пользователи',
    action: "manage",
    subject: "requests"
  },
  {
    title: 'Заявки на доступ',
    icon: { icon: 'tabler-mail' },
    to: 'apps-access-list',
    action: "manage",
    subject: "requests"
  },

  {
    heading: 'Администрирование',

  },
  {
    title: 'Уровни доступа',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-usertypes-list',
  },
  {
    title: 'Лог пользователей',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-logs-list',
  },
  {
    title: 'Должности',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-userposts-list',
  },
  {
    title: 'Шкалы',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-scales-list',
  },
  {
    title: 'Вопросы',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-questions-list',
  },
  {
    title: 'СТЭНы',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-stans-list',
  },
  {
    title: 'Инструкции',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-instructions-show',
  },

  {
    title: 'Пользователи',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-users-list',
  },
  {
    title: 'Доступ пользователя к ОО',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-user-oo-list',
  },
  {
    title: 'Справочник ОО',
    icon: { icon: 'ic:baseline-list' },
    to: 'apps-oo-list',
  },
  {
    title: 'Сервисные функции ОО',
    icon: { icon: 'fluent-mdl2:process-meta-task' },
    to: 'apps-service-functions',
  },
]
