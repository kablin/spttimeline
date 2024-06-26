<template>
  <div class="back-red color-white d-flex justify-center align-center gap-10 py-3 cursor-pointer">
    <div class="fs-18 fw-600 ">загрузить еще</div>
    <VImg max-width="80px" src="/images/icons/arrow-right.svg" class=" " />
  </div>

  <div class="d-flex pa-10">
    <div class=" d-flex flex-column">
      <div class=" me-auto">
        <RouterLink to="/" class="app-logo ">
          <VImg min-width="190" max-width="190" min-height="90" src="/images/logowhite.svg"
            class="auth-illustration mb-2" />
        </RouterLink>

      </div>
      <div class="d-flex justify-space-between mt-4">
        <VImg max-width="22" min-width="22" min-height="22" src="/images/icons/telegrammw.svg" class=" " />
        <VImg max-width="22" src="/images/icons/hzw.svg" class=" " />
        <VImg max-width="22" src="/images/icons/watsupw.svg" class=" " />
        <VImg max-width="22" src="/images/icons/youtubew.svg" class=" " />
        <VImg max-width="22" src="/images/icons/vkw.svg" class=" " />
      </div>
      <p class="color-white fs-15  mt-5">© 2023-{{ new Date().getFullYear() }} Bright People<br>Агентство "Яркие люди"</p>

    </div>


    <div class="ps-15">

      <p class="color-white fs-15  mt-5">КОНТАКТЫ<br>
        ООО «Компания «Брайт пипл»<br>ИНН 772382011<br>ОГРН 1117746957426
      </p>
      <p class="color-white fs-15  mt-5">

        123557, г. Москва, пер Электрический, д.1,<br> стр.12, помещ./эт. I/7 ком 708<br>
        +7 (495) 648-63-58<br> <a class="color-white" href="mailto:tickets@br-people.ru">tickets@br-people.ru</a></p>

    </div>
  </div>
</template>
