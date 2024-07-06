<script setup>

const formActive = ref(false)

const props = defineProps({
  formActive: {
    type: Boolean,
  },
  title: {
    type: String,
  },
  text: {
    type: String,
  },

})

const emit = defineEmits(["closeform"]);

watchEffect(() => {
  //alert (props.formActive)
  formActive.value = props.formActive
})

</script>





<template>
 
 <v-dialog max-width="800" v-model="formActive" >
          
              <v-card :title="props.title">
                <v-card-text class="dialog-text" v-html="props.text" />
                <v-card-actions>
                  <v-spacer></v-spacer>
                 
                  <v-btn text="Закрыть" variant="flat" color="#602699" rounded="0"  @click="formActive = false;   emit('closeform', false);"></v-btn>
                </v-card-actions>
              </v-card>
          </v-dialog>

</template>





<style lang="scss">
.dialog-text
{
   li {
   
    padding-left:40px;
   }

}
</style>
