export default [
  {
    title: 'Пользователи',
    icon: { icon: 'tabler-file' },
    action: "manage",
    subject: "requests",

    children: [
      {
        title: 'Заявки на доступ',
        icon: { icon: 'tabler-mail' },
        to: 'apps-access-list',
        action: "manage",
        subject: "requests"

      },
     
    ]
  },
]