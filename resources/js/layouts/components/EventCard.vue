<script setup>
const props = defineProps({
  title: {
    type: String,
    required: false,
  },
  usercount: {
    type: String,
    required: false,
  },

  date: {
    type: Date,
    required: true,
  },

  time: {
    type: String,
    required: true,
  },

  color: {
    type: String,
    required: false,
    default: "none",
  },

  about: {
    type: String,
    required: false,
  },

  who: {
    type: String,
    required: false,
  },

  bt_type: {
    type: String,
    required: false,
  },
});
</script>




<template>
  <v-card class="event-card">
    <div class="d-flex justify-space-between px-3 pt-3">
      <div v-if="usercount" class="usercount">
        <VIcon size="20" icon="humbleicons:user-add" />{{ usercount }}
      </div>
      <div>
        <VImg
          width="97"
          src="/images/event-pic.png"
          class="auth-illustration mb-2"
        />
      </div>
      <div>
        <div>
          <VAvatar :color="color" size="large">
            {{ date.toLocaleString("ru-Ru", { weekday: "short" }) }}<br />
            {{ date.getDay() }}
          </VAvatar>
        </div>
        <div class="text-center month-name">
          {{ date.toLocaleString("ru-Ru", { month: "short" }) }}<br />
        </div>
      </div>
    </div>
    <div class="d-flex mt-2">
      <VChip
        color="primary"
        class="text-center mx-auto"
        :label="true"
        variant="outlined"
      >
        <div class="text-center">{{ time }}</div>
      </VChip>
    </div>

    <v-card-text class="text-center color-blue">
      {{ title }}
    </v-card-text>

    <v-card-text class="text-center v-card-text_fw-900">
      {{ about }}
    </v-card-text>

    <v-card-text>
      {{ who }}
    </v-card-text>

    <v-card-actions class="pa-0">
      <v-btn color="primary"  rounded="0"  class="w-50 mx-0">
        <VIcon start icon="tabler-search" />
        Подробнее</v-btn>

       <v-btn v-if="bt_type=='plus'"  rounded="0"  variant="flat" type="submit" class="w-50 mx-0">    <VIcon size="20" icon="tabler-plus" /> Регистрация</v-btn>
       <v-btn v-else-if="bt_type=='cancel'" color="error" rounded="0"  variant="flat" type="submit" class="w-50 mx-0">    <VIcon  size="20" class="me-0" icon="tabler-circle-x" /> Отмена</v-btn>
       <v-btn v-else-if="bt_type=='ok'" color="success" rounded="0"  variant="flat" type="submit" class="w-50 mx-0">    <VIcon    size="20" class="me-0" icon="tabler-check" /> OK</v-btn>
       <v-btn v-else color="success" rounded="0" variant="flat" type="submit" class="w-50 mx-0">Регистрация</v-btn>
    </v-card-actions>
  </v-card>
</template>





<style lang="scss">
.event-card {
  max-width: 230px;
  border: 2px solid #D2D2D2;

  .v-card-text {
    font-family: Montserrat;
    font-size: 10.39px;
    font-weight: 400;
    padding: 10px;
    line-height: 13.4px;
    letter-spacing: 0.09px;
    text-align: center;

    &_fw-900 {
      font-weight: 900;
    }
  }

  .v-btn__content {
    font-family: Montserrat;
    font-size: 10.39px;
    font-weight: 600;
    line-height: 17.82px;
    letter-spacing: 0.13575758039951324px;
    text-align: center;
  }

  .v-avatar {
    border: solid 1px;
    font-size: 12.83px;
    font-weight: 700;
    line-height: 15.4px;
    letter-spacing: 0.08555514365434647px;
    text-align: center;
  }

  .month-name {
    font-size: 10px;
  }

  .usercount {
    font-size: 9px;
  }
}
</style>
