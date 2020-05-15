<template>
    <div id="holi" class="sheet">
        <div id="spreadsheet"></div>
        <input type="button" value="Add new row" @click="tabla.insertRow()" />
        <input type="button" value="getdata" @click="info = tabla.getStyle()" />
        <input type="button" value="setstyle" @click="tabla.setStyle('A1','background-color','green')" />
    </div>
</template>
<script>

import jexcelStyle from "jexcel/dist/jexcel.css"; // eslint-disable-line no-unused-vars
import jexcel from "jexcel"; // eslint-disable-line no-unused-vars

export default {
  name : 'excel',
  data : function() {
    return {
      info : null,
      options : {
          data : [
            ['Mazda', 2001, 2000],
            ['Pegeout', 2010, 5000],
            ['Honda Fit', 2009, 3000],
            ['Honda CRV', 2010, 6000],
          ],
          minDimensions:[30,30],
          toolbar:[                        
            {
                type: 'select',
                k: 'font-family',
                v: ['Arial','Verdana']
            },
            {
                type: 'select',
                k: 'font-size',
                v: ['9px','10px','11px','12px','13px','14px','15px','16px','17px','18px','19px','20px']
            },
            {
                type: 'i',
                content: 'format_align_left',
                k: 'text-align',
                v: 'left'
            },
            {
                type:'i',
                content:'format_align_center',
                k:'text-align',
                v:'center'
            },
            {
                type: 'i',
                content: 'format_align_right', 
                k: 'text-align',
                v: 'right'
            },
            {
                type: 'i',
                content: 'format_bold',
                k: 'font-weight',
                v: 'bold'
            },
            {
                type: 'color',
                content: 'format_color_text',
                k: 'color'
            },
            {
                type: 'color',
                content: 'format_color_fill',
                k: 'background-color'
            },
          ],
          onevent:function() {
            console.log("foucs")
          }
      },
      tabla : null
    }
  },
  methods : {
    drop : function(event) {
      event.preventDefault();      
      var parametro = event.dataTransfer.getData("parametro");
      var id = event.dataTransfer.getData("id");
      this.tabla.setValue("D3",parametro)
      console.log(event.target)
    },
    getdata: () => {
      this.tabla.getJson([true])
    }
  },
  mounted: function() { 
      var vm = this
      this.tabla = jexcel(this.$el, this.options);      
      Object.assign(this, this.tabla);
      window.addEventListener('drop', function(event) {
        vm.drop(event)
      },false)
  },  
}

document.addEventListener("dragover", function( event ) {
    // prevent default to allow drop      
    event.preventDefault();
}, false);

/*document.addEventListener("drop", function( event ) {
      // prevent default action (open as link for some elements)
      event.preventDefault();
      var parametro = event.dataTransfer.getData("parametro");
      var id = event.dataTransfer.getData("id");
      Vue.tabla.setValue(5,5,"holi")
      console.log(event)
      console.log(parametro + '-' + id)
      // move dragged elem to the selected drop target          
  }, false);*/
</script>

<style>
/* fallback */
@font-face {
  font-family: 'Material Icons';
  font-style: normal;
  font-weight: 400;
  src: url(https://fonts.gstatic.com/s/materialicons/v50/flUhRq6tzZclQEJ-Vdg-IuiaDsNc.woff2) format('woff2');
}

.material-icons {
  font-family: 'Material Icons';
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  word-wrap: normal;
  direction: ltr;
  -webkit-font-feature-settings: 'liga';
  -webkit-font-smoothing: antialiased;
}

.jexcel_toolbar {
  width : inherit !important;
  height : inherit !important;
}
</style>