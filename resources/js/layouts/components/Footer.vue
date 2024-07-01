<template>
  <div class=" pa-10 d-none d-sm-flex">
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


    <div class="ps-15 mt-auto">

      <p class="color-white fs-15  mt-5">КОНТАКТЫ<br>
        ООО «Компания «Брайт пипл»<br>ИНН 772382011<br>ОГРН 1117746957426
      </p>
      <p class="color-white fs-15  mt-5">

        123557, г. Москва, пер Электрический, д.1,<br> стр.12, помещ./эт. I/7 ком 708<br>
        +7 (495) 648-63-58<br> <a class="color-white" href="mailto:tickets@br-people.ru">tickets@br-people.ru</a></p>

    </div>
  </div>


  <div class="d-flex d-sm-none py-8">

    <div class="d-flex">
      <div>
        <div class="ms-10 d-flex flex-column gap-8 me-3">
          <VImg max-width="22" min-width="22" min-height="22" src="/images/icons/telegrammw.svg" class=" " />
          <VImg max-width="22" src="/images/icons/watsupw.svg" class=" " />
          <VImg max-width="22" src="/images/icons/youtubew.svg" class=" " />
          <VImg max-width="22" src="/images/icons/vkw.svg" class=" " />
        </div>
      </div>
      <div class="d-flex flex-column  ms-5  align-center">
        <p class="fw-600 white-color ma-0 fs-13 vertical "> ПОДПИШИТЕСЬ</p>
        <hr class=" h-100  white-color mt-3">
      </div>

    </div>
    <div class=" mx-auto ">
        <RouterLink to="/" class="app-logo ">
          <VImg min-width="150" max-width="190" min-height="90" src="/images/logowhite.svg"
            class="auth-illustration mb-2" />
        </RouterLink>
        <p class="color-white fs-15  mt-5">© 2023-{{ new Date().getFullYear() }} Bright People<br>Агентство "Яркие люди"</p>

      </div>


  </div>
</template>
