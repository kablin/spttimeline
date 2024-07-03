<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore";

const serviceStore = useServiceStore();
const router = useRouter();

const messageShow = ref(false);
const infoMessage = ref("");
const titleMessage = ref("");

import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {

    }

  })
}


</script>

<template>
  <section class="page container">
    <v-dialog v-model="messageShow" width="auto">
      <DialogCloseBtn @click="messageShow = !messageShow" />
      <v-card class="px-4">
        <v-card-title>
          {{ titleMessage }}
        </v-card-title>
        <v-card-text v-html="infoMessage"> </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <VForm ref="refVForm" @submit.prevent="onSubmit">

      <VRow class="">
        <VCol cols="7" class="">

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="Формат*" :rules="[requiredValidator]" class="" :items="['Тот', 'Этот']" />
              <VSelect label="Тип*" class="" :rules="[requiredValidator]" :items="['Профиль', 'Фас']" />
              <VSelect label="Возраст" class="" :items="['18+', '6+']" />
              <VTextField clearable class="" label="Стоимость" variant="outlined" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VTextField clearable class="" type="date" :rules="[requiredValidator]" label="Дата начала"
                variant="outlined" />
              <VTextField clearable class="" type="time" :rules="[requiredValidator]" label="Время начала"
                variant="outlined" />
              <VTextField clearable class="" type="date" label="Дата завершения" variant="outlined" />
              <VTextField clearable class="" type="time" label="Время завершения" variant="outlined" />
            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="Адрес провеедния мероприятия" class="" :items="['Москва', 'Петербург']" />
            </VCol>
          </VRow>



          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VTextField clearable class="" label="Ссылка на билетного оператора" variant="outlined" />
              <VTextField clearable class="" label="Ссылка на видео" variant="outlined" />
            </VCol>
          </VRow>



          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="Спикер" class="" :items="['Загладин', 'Иванов']" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect multiple label="Партнеры" class="" :items="['Загладин', 'Иванов', 'Петров', 'Сидоров']" />
            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="Количество участников" class="" :items="['Не огарничено', '1', '5', '50']" />
            </VCol>
          </VRow>


        </VCol>



        <VCol cols="5">

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VTextField clearable class="" :rules="[requiredValidator]" label="Название мероприятия*" />

            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="12" class="htmledit" >
              <VLabel> Анонс короткий*</VLabel>
              <QuillEditor style="max-height: 180px;" :rules="[requiredValidator]"  content-type="html" toolbar="full" label="Название мероприятия*" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="htmledit" >
              <VLabel> Анонс длинный*</VLabel>
              <QuillEditor style="max-height: 180px;" :rules="[requiredValidator]"  content-type="html" toolbar="full" label="Название мероприятия*" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="">
              <VCheckbox label="Рассылка приглашений"  inline />
            </VCol>
          </VRow>


          <VRow class="mb-5">
            <VCol cols="12" class="">
              <VBtn   variant="outlined" class="me-4">
                К списку мероприятий
              </VBtn>

              <VBtn type="submit" color="success">
                Отправить заявку
              </VBtn>

            </VCol>
          </VRow>


        </VCol>

      </VRow>
    </VForm>
  </section>
</template>

<style lang="scss">
.page {
  .app-user-search-filter {
    inline-size: 31.6rem;
  }

  .text-capitalize {
    text-transform: capitalize;
  }

  .htmledit
  {
     min-height: 310px;

  }
  .user-list-name:not(:hover) {
    color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
  }

  .gray-color {
    font-family: Montserrat;
    font-size: 20px;
    font-weight: 700;
    line-height: 21px;
    letter-spacing: 0.16px;
    text-align: left;
    color: #999999;
  }

  .shadow {
    box-shadow: 20px 20px 0 #f1f1f1, 20px -20px 0 0 #f1f1f1, 0px 4px 20px 0px #0000000d;
    margin-top: 20px;
    margin-bottom: 40px;
  }
}

#tooltip-share {
  .v-overlay__content {
    pointer-events: initial;
    opacity: 0.8;

    a {
      color: white;
    }
  }
}
</style>
