<script setup>
import { VideoPlayer } from '@videojs-player/vue'
import 'video.js/dist/video-js.css'

const panelStatus = ref(0)


const courseDetails =
{
  title: 'Тайга. Курс выживания',
  instructor: 'Медведев Кедр Борисович',
  about: 'Несколько человек хотят совершить перелёт в провинциальный город Северск, но плохие погодные условия не позволяют небольшим самолётам провинциального аэродрома подняться в воздух. Они находят лётчика, готового на незапланированный рейс в город, и вылетают. Среди пассажиров есть преступник. Он захватывает самолёт и заставляет пилота совершить посадку в лесу, дабы избежать преследования китайцев, у которых он украл деньги. Самолёт терпит крушение, пилот погибает, а девять пассажиров выживают. Им предстоит выжить в сложнейших условиях суровой тайги, дожидаясь помощи. ',
  skillLevel: '4',
  totalStudents: '50',
  language: 'Русский',
  isCaptions: true,
  totalLectures: '50',
  length: '45',
  description: 'Курс выживания в условиях дикой природы рассчитан на туристов, альпинистов, охотников и всех тех, кто хотя бы иногда выбирается за пределы городов. Выходя на серьезный маршрут или банально отправляясь в лес за грибами, мы сталкиваемся с многочисленными объективными (природными) и субъективными (зависящими от нас) опасностями. Данный курс позволит вам систематизировать старые и приобрести новые знания и навыки, необходимые для успешного выхода из различных экстремальных ситуаций в диких условиях и не только.',
  instructorPosition: 'Мастер',
  content: [
    {
      title: "Часть1",
      status: 'Done',
      time: '12',
      topics: [
        {
          isCompleted: true,
          title: 'Раздел1',
          time: '25'

        },
        {
          isCompleted: true,
          title: 'Раздел2',
          time: '25'

        }


      ]
    }
    ,
    {
      title: "Часть2",
      status: 'Done',
      time: '12',
      topics: [
        {
          isCompleted: true,
          title: 'Раздел1',
          time: '25'

        },
        {
          isCompleted: true,
          title: 'Раздел2',
          time: '25'

        }


      ]
    }

  ]
}








</script>


<template>
  <VCard class="overflow-visible course-details mt-10 px-8">
    <VCardText>
      <VRow>
        <!-- 👉 Course Details  -->
        <VCol cols="12" md="8">
          <VCardItem class="pa-0 mb-2">
            <VCardTitle class="mb-2">
              {{ courseDetails?.title }}
            </VCardTitle>
            <VCardSubtitle>Prof.<span class="font-weight-medium text-high-emphasis ms-1"> {{ courseDetails?.instructor
            }}</span></VCardSubtitle>
            <template #append>
              <div class="d-flex gap-2 align-center">
                <VChip variant="tonal" color="error" label>
                  UI/UX
                </VChip>
                <IconBtn>
                  <VIcon icon="tabler-share" size="26" />
                </IconBtn>
                <IconBtn>
                  <VIcon icon="tabler-bookmarks" size="26" />
                </IconBtn>
              </div>
            </template>
          </VCardItem>

          <VCard flat border>
            <div class="px-2 pt-2">
              <VideoPlayer src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-576p.mp4"
                poster="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg" controls plays-inline
                :height="$vuetify.display.mdAndUp ? 440 : 250" class="w-100 rounded" />
            </div>
            <VCardText>
              <h5 class="text-h5 mb-3">
                About this course
              </h5>
              <p class="text-body-1">
                {{ courseDetails?.about }}
              </p>
              <VDivider class="my-6" />
              <h5 class="text-h5 mb-3">
                By the numbers
              </h5>
              <div class="d-flex gap-x-12 gap-y-5 flex-wrap">
                <div>
                  <VList class="card-list">
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-checks" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Skill Level: {{ courseDetails?.skillLevel }}
                      </VListItemTitle>
                    </VListItem>
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-user" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Students: {{ courseDetails?.totalStudents }}
                      </VListItemTitle>
                    </VListItem>
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-flag" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Languages: {{ courseDetails?.language }}
                      </VListItemTitle>
                    </VListItem>
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-file-text" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Captions: {{ courseDetails?.isCaptions }}
                      </VListItemTitle>
                    </VListItem>
                  </VList>
                </div>
                <div>
                  <VList class="card-list">
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-pencil" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Lectures: {{ courseDetails?.totalLectures }}
                      </VListItemTitle>
                    </VListItem>
                    <VListItem>
                      <template #prepend>
                        <VIcon icon="tabler-clock" />
                      </template>
                      <VListItemTitle class="text-body-1">
                        Video: {{ courseDetails?.length }}
                      </VListItemTitle>
                    </VListItem>
                  </VList>
                </div>
              </div>
              <VDivider class="my-6" />
              <h5 class="text-h5 mb-3">
                Description
              </h5>
              <!-- eslint-disable-next-line vue/no-v-html -->
              <div v-html="courseDetails?.description" />
              <VDivider class="my-6" />
              <h5 class="text-h5 mb-2">
                Instructor
              </h5>
              <div class="d-flex align-center">
                <VAvatar :image="courseDetails?.instructorAvatar" size="38" class="me-3" />
                <div>
                  <div class="text-body-1 font-weight-medium">
                    {{ courseDetails?.instructor }}
                  </div>
                  <div class="text-sm text-disabled">
                    {{ courseDetails?.instructorPosition }}
                  </div>
                </div>
              </div>
            </VCardText>
          </VCard>
        </VCol>

        <!-- 👉 Course Progress -->
        <VCol cols="12" md="4">
          <div class="course-content">
            <VExpansionPanels v-model="panelStatus" variant="accordion" class="expansion-panels-width-border">
              <template v-for="(section, index) in courseDetails?.content" :key="index">
                <VExpansionPanel elevation="0" :value="index">
                  <template #title>
                    <div>
                      <h5 class="text-h5 mb-1">
                        {{ section.title }}
                      </h5>
                      <div class="text-medium-emphasis font-weight-normal">
                        {{ section.status }} | {{ section.time }}
                      </div>
                    </div>
                  </template>
                  <template #text>
                    <VList class="card-list px-2">
                      <VListItem v-for="(topic, id) in section.topics" :key="id" class="py-4">
                        <template #prepend>
                          <VCheckbox class="me-3" :model-value="topic.isCompleted" />
                        </template>
                        <VListItemTitle class="text-high-emphasis font-weight-medium mb-1">
                          {{ topic.title }}
                        </VListItemTitle>
                        <VListItemSubtitle>
                          <span class="text-disabled text-base">{{ topic.time }}</span>
                        </VListItemSubtitle>
                      </VListItem>
                    </VList>
                  </template>
                </VExpansionPanel>
              </template>
            </VExpansionPanels>
          </div>
        </VCol>
      </VRow>
    </VCardText>
  </VCard>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
</route>


<style lang="scss">
.testing-process {
  .v-card-title {
    white-space: unset;
  }
}




body {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;

}



.v-application {
  background-image: url("/images/main-back.png") !important;
  background-size: cover;
  --v-theme-background: #f00303;
  --v-theme-on-background: #eb0505;
  --skin-theme-background: #d10d0d;
}
</style>
