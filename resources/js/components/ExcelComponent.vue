<template>  
  <div class="sheet">
      <!--<div class="btn btn-primary" @click="getdata">Funciones</div>
      <div class="btn btn-primary" @click="getCabecera">Cabecera</div>-->
  </div>      
</template>
<script>

import jexcelStyle from "jexcel/dist/jexcel.css"; // eslint-disable-line no-unused-vars
import jexcel from "jexcel"; // eslint-disable-line no-unused-vars
import { Store } from "vuex";

export default {
  name : 'excel',
  props: ['trans'],
  data : function() {
    var vm = this
    return {
      info : null,
      options : {
          tableOverflow: true,
          tableWidth: "100%",
          tableHeight: "450px",
          data : [            
          ],
          text : {
            insertANewColumnAfter : 'Insertar una nueva columna despues',
            insertANewColumnBefore : 'Insertar una nueva columna antes',
            deleteSelectedColumns : 'Eliminar columnas seleccionada',
            renameThisColumn : 'Renombrar esta columna',
            orderAscending : 'Ordenar Ascedentemente',
            orderDescending : 'Ordenar Descendentemente',
            insertANewRowAfter : this.trans.insert_new_row_after,
            insertANewRowBefore : this.trans.insert_new_row_before,
            deleteSelectedRows : this.trans.delete_row_selected,
            mergeCells : this.trans.merge_cells,
            removeMergeCells : this.trans.unmerge_cells,
            conditionals: this.trans.conditionals,
            conditionalsControl: this.trans.conditionals_control
          },
          rowResize : true,
          minDimensions:[this.$store.state.num_columnas,this.$store.state.num_filas],
          toolbar:[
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
          contextMenu: function(obj, x, y, e) {
            var items = [];
            if (y == null) {
                // Insert a new column
                if (obj.options.allowInsertColumn == true) {
                    items.push({
                        title:obj.options.text.insertANewColumnBefore,
                        onclick:function() {
                            obj.insertColumn(1, parseInt(x), 1);
                        }
                    });
                }
                if (obj.options.allowInsertColumn == true) {
                    items.push({
                        title:obj.options.text.insertANewColumnAfter,
                        onclick:function() {
                            obj.insertColumn(1, parseInt(x), 0);
                        }
                    });
                }
                // Delete a column
                if (obj.options.allowDeleteColumn == true) {
                    items.push({
                        title:obj.options.text.deleteSelectedColumns,
                        onclick:function() {
                            obj.deleteColumn(obj.getSelectedColumns().length ? undefined : parseInt(x));
                        }
                    });
                }
                // Rename column
                if (obj.options.allowRenameColumn == true) {
                    items.push({
                        title:obj.options.text.renameThisColumn,
                        onclick:function() {
                            obj.setHeader(x);
                        }
                    });
                }
                // Sorting
                if (obj.options.columnSorting == true) {
                    // Line
                    items.push({ type:'line' });

                    items.push({
                        title:obj.options.text.orderAscending,
                        onclick:function() {
                            obj.orderBy(x, 0);
                        }
                    });
                    items.push({
                        title:obj.options.text.orderDescending,
                        onclick:function() {
                            obj.orderBy(x, 1);
                        }
                    });
                }
            } else {
                // Insert new row
                if (obj.options.allowInsertRow == true) {
                    items.push({
                        title:obj.options.text.insertANewRowBefore,
                        onclick:function() {
                            obj.insertRow(1, parseInt(y), 1);
                        }
                    });
                    
                    items.push({
                        title:obj.options.text.insertANewRowAfter,
                        onclick:function() {
                            obj.insertRow(1, parseInt(y));
                        }
                    });
                }

                if (obj.options.allowDeleteRow == true) {
                    items.push({
                        title:obj.options.text.deleteSelectedRows,
                        onclick:function() {
                            obj.deleteRow(obj.getSelectedRows().length ? undefined : parseInt(y));
                        }
                    });
                }

                if (x) {
                    if (obj.options.allowComments == true) {
                        items.push({ type:'line' });

                        var title = obj.records[y][x].getAttribute('title') || '';

                        items.push({
                            title: title ? obj.options.text.editComments : obj.options.text.addComments,
                            onclick:function() {
                                obj.setComments([ x, y ], prompt(obj.options.text.comments, title));
                            }
                        });

                        if (title) {
                            items.push({
                                title:obj.options.text.clearComments,
                                onclick:function() {
                                    obj.setComments([ x, y ], '');
                                }
                            });
                        }
                    }
                }
            }

            // Line
            items.push({ type:'line' });

            items.push({
              title: obj.options.text.mergeCells,
              onclick: function () {
                  var numRows = obj.getSelectedRows().length
                  var numCols = obj.getSelectedColumns().length

                  var Rows = obj.getSelectedRows()[0].dataset.y
                  var Cols = obj.getSelectedColumns()[0]
                  var celda = getCelda(Cols,Rows)                  
                  //merge (incio_celda,columna, filas)
                  obj.setMerge(celda, numCols, numRows);
              }            
            });

            items.push({
              title: obj.options.text.removeMergeCells,
              onclick: function () {
                  var numRows = obj.getSelectedRows().length
                  var numCols = obj.getSelectedColumns().length
                  var Rows = obj.getSelectedRows()[0].dataset.y
                  var Cols = obj.getSelectedColumns()[0]                  
                  var celda = getCelda(Cols,Rows)                  
                  //merge (incio_celda,columna, filas)
                  obj.removeMerge(celda);
              }
            });

            // Line
            items.push({ type:'line' });
            items.push({
              title: obj.options.text.conditionals,
              onclick: function () {
                  vm.$store.state.tipo_control = false
                  var Rows = obj.getSelectedRows()[0].dataset.y
                  var Cols = obj.getSelectedColumns()[0]
                  $('#fila_seleccionada').val(Rows)
                  $('#columna_seleccionada').val(Cols)
                  $('#simpleModal').modal('show')
                  $('.selectpicker').selectpicker('refresh')
              }
            });
                        
            items.push({
              title: obj.options.text.conditionalsControl,
              onclick: function () {
                  vm.$store.state.tipo_control = true
                  var Rows = obj.getSelectedRows()[0].dataset.y
                  var Cols = obj.getSelectedColumns()[0]
                  $('#fila_seleccionada').val(Rows)
                  $('#columna_seleccionada').val(Cols)
                  $('#simpleModal').modal('show')
                  $('.selectpicker').selectpicker('refresh')
              }
            });
          return items;
        }
      },
      tabla : null
    }
  },
  methods : {
    drop : function(event) {
      event.preventDefault();
      var parametro = event.dataTransfer.getData("nombre")
      var id = event.dataTransfer.getData("id")
      var nombre_tabla = event.dataTransfer.getData("nombre_tabla")
      var categoria = event.dataTransfer.getData("categoria")
      if(typeof event.target.dataset.x !== 'undefined') {
        var x = event.target.dataset.x
        var y = event.target.dataset.y
        var celda = getCelda(x,y)
        var old_valor = this.tabla.getValueFromCoords(x,y)
        if(old_valor != '') {

          this.tabla.setValueFromCoords(x,y,old_valor + "\n + {{"+parametro+"}}")

        } else {
          this.tabla.setComments(celda,parametro)
        }

        this.tabla.setStyle(celda,'overflow','hidden')
        let fila = parseInt(y)
        var muestras = JSON.parse(JSON.stringify(this.$store.state.muestras))
        if(this.$store.state.vertical == true) {
          for (const muestra in muestras) {
            for (const analito in muestras[muestra]["analitos"]) {
              if(categoria == "muestra" && fila < 30) {
                this.tabla.setValueFromCoords(x,fila,muestras[muestra][nombre_tabla])
                fila = fila + 1
              } else if(categoria == "analito" && fila < 30) {
                this.tabla.setValueFromCoords(x,fila,muestras[muestra]['analitos'][analito][nombre_tabla])
                fila = fila + 1
              }
            }
          }
        } else {
          for (const muestra in muestras) {
            if(categoria == "muestra" && fila < 30) {
              this.tabla.setValueFromCoords(x,fila,muestras[muestra][nombre_tabla])
              fila = fila + 1
            } else if(categoria == "analito" && fila < 30) {
              this.tabla.setValueFromCoords(x,fila,muestras[muestra]['analitos'][analito][nombre_tabla])
              fila = fila + 1
            }
          }
        }
      } else {
        console.log('campo no valido')
      }
    },
    getdata: function() {
      console.log(this.tabla.getMerge())
      console.log(this.tabla.getStyle())
      //$('.selectpicker').selectpicker('refresh');
    },
    getCabecera: function() {
      let comentarios = this.tabla.getComments()
      let contenido = this.tabla.getJson()
      let cabecera = []
      console.log(contenido)
      //obtengo la primera fila con comentario de ahi hacia abajo de bloqueda.
      for(var celda in comentarios) {
        let fila_inicio_datos = celda.substring(celda.length - 1, celda.length)
        for(var i = 0;i<fila_inicio_datos-1;i++) {
          cabecera.push(contenido[i])
        }
        break;
      }
      console.log(cabecera)
    }
  },
  mounted: function() {
      //this.$store.state.propiedades = new Array(minDimensions[0])
      //console.log(this.$store.state.propiedades)
      //$("#orientacion").modal('show')
      
      this.$store.state.pagina_planilla = true
      var vm = this
      this.tabla = jexcel(this.$el, this.options);
      this.$store.commit('setTabla', {data: this.tabla})
      Object.assign(this, this.tabla);
      window.addEventListener('drop', function(event) {
        vm.drop(event)
      },false)
  },
}

function getCelda(x,y) {
  var celda
  x = parseInt(x)
  y = parseInt(y) + 1
  switch (x) {
    case 0:
      celda = 'A' + y
      break;
    case 1:
      celda = 'B' + y
      break;
    case 2:
      celda = 'C' + y
      break;
    case 3:
      celda = 'D' + y
      break;
    case 4:
      celda = 'E' + y
      break;
    case 5:
      celda = 'F' + y
      break;
    case 6:
      celda = 'G' + y
      break;
    case 7:
      celda = 'H' + y
      break;
    case 8:
      celda = 'I' + y
      break;
    case 9:
      celda = 'J' + y
      break;
    case 10:
      celda = 'K' + y
      break;
    case 11:
      celda = 'L' + y
      break;
    case 12:
      celda = 'M' + y
      break;
    case 13:
      celda = 'N' + y
      break;
    case 14:
      celda = 'O' + y
      break;
    case 15:
      celda = 'P' + y
      break;
    case 16:
      celda = 'Q' + y
      break;
    case 17:
      celda = 'R' + y
      break;
    case 18:
      celda = 'S' + y
      break;
    case 19:
      celda = 'T' + y
      break;
    case 20:
      celda = 'U' + y
      break;
    case 21:
      celda = 'V' + y
      break;
    case 22:
      celda = 'W' + y
      break;
    case 23:
      celda = 'X' + y
      break;
    case 24:
      celda = 'Y' + y
      break;
    case 25:
      celda = 'Z' + y
      break;
    case 26:
      celda = 'AA' + y
      break;
    case 27:
      celda = 'AB' + y
      break;
    case 28:
      celda = 'AC' + y
      break;
    case 29:
      celda = 'AD' + y
      break;
    case 30:
      celda = 'AE' + y
      break;
    case 31:
      celda = 'AF' + y
      break;
    case 32:
      celda = 'AG' + y
      break;
    case 33:
      celda = 'AH' + y
      break;
    case 34:
      celda = 'AI' + y
      break;
    case 35:
      celda = 'AJ' + y
      break;
    case 36:
      celda = 'AK' + y
      break;
    case 37:
      celda = 'AL' + y
      break;
    case 38:
      celda = 'AM' + y
      break;
    case 39:
      celda = 'AN' + y
      break;
    case 40:
      celda = 'AO' + y
      break;
    case 41:
      celda = 'AP' + y
      break;
    case 42:
      celda = 'AQ' + y
      break;
    case 43:
      celda = 'AR' + y
      break;
    case 44:
      celda = 'AS' + y
      break;
    case 45:
      celda = 'AT' + y
      break;
    case 46:
      celda = 'AU' + y
      break;
    case 47:
      celda = 'AV' + y
      break;
    case 48:
      celda = 'AW' + y
      break;
    case 49:
      celda = 'AX' + y
      break;
    case 50:
      celda = 'AY' + y
      break;
    case 51:
      celda = 'AZ' + y
      break;
    case 52:
      celda = 'BA' + y
      break;
    case 53:
      celda = 'BB' + y
      break;
    case 54:
      celda = 'BC' + y
      break;
    case 55:
      celda = 'BD' + y
      break;
    case 56:
      celda = 'BE' + y
      break;
    case 57:
      celda = 'BF' + y
      break;
    case 58:
      celda = 'BG' + y
      break;
    case 59:
      celda = 'BH' + y
      break;
    case 60:
      celda = 'BI' + y
      break;
  } 
  return celda
}
document.addEventListener("dragover", function( event ) {
    // prevent default to allow drop
    event.preventDefault();
}, false);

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
}
</style>