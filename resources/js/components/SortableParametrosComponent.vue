<template>
  <div>    
      <draggable                                
        draggable=".item"        
        :group="{ name: 'people', pull: 'clone', put: false }"
        :sort="false"
      >
        <div 
          style="cursor:move"
          class="item"         
          v-for="element in lista"
          :key="element.name"
        >
          <i class="fas fa-thumbtack"></i> {{ element.name }}
        </div>
      </draggable>    
  </div>
</template>

<script>
import draggable from "vuedraggable";
let id = 1;
export default {
  props : ['lista'],  
  components: {
    draggable
  },    
};
</script>
