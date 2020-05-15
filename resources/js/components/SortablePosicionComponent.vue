<template>
  <div>    
      <h3>Draggable 2</h3>
      <draggable
        v-model="myList"               
        class="dragArea list-group"        
        group="people"        
      >
        <div
          class="list-group-item"
          v-for="element in $store.state.lista_muestra2"
          :key="element.name"
        >
          {{ element.name }}
        </div>
      </draggable>    
  </div>
</template>

<script>
import draggable from "vuedraggable";
export default {   
  components: {
    draggable
  },
  computed: {
    myList: {
        get() {
            return this.$store.state.myList
        },
        set(value) {
            this.$store.commit('updateList', value)
        }
    }
  } 
};
</script>
