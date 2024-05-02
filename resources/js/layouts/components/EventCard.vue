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
    default: 'none',
  },

  about: {
    type: String,
    required: false,

  },

  who: {
    type: String,
    required: false,

  },


})


</script>




<template>
  <v-card class="pa-3 event-card">
    <div class="d-flex  ">
      <div v-if="usercount" class="usercount">
        <VIcon size="20" icon="humbleicons:user-add" />{{ usercount }}
      </div>
      <div>
        <VImg width="97" src="/images/event-pic.png" class="auth-illustration  mb-2" />
      </div>
      <div>
        <div>
          <VAvatar :color="color" size="large">
            {{ date.toLocaleString("ru-Ru", { weekday: "short" }) }}<br>
            {{ date.getDay() }}
          </VAvatar>
        </div>
        <div class="text-center month-name">
          {{ date.toLocaleString("ru-Ru", { month: "short" }) }}<br>
        </div>
      </div>

    </div>
    <div class="d-flex mt-2">
      <VChip color="primary" class="text-center mx-auto" :label="true" variant="outlined">
        <div class="text-center"> {{ time }} </div>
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

  </v-card>
</template>





<style lang="scss">
.event-card {
  max-width: 230px;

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
