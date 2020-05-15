/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */
import Vue from 'vue'
import Vuex from 'vuex'
import 'es6-promise/auto'

Vue.use(Vuex)
// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

Vue.component('example-component', require('./components/ExampleComponent.vue').default);
//Vue.component('sortable-parametros', require('./components/SortableParametrosComponent.vue').default);
//Vue.component('sortable-posicion', require('./components/SortablePosicionComponent.vue').default);
Vue.component('excel', require('./components/ExcelComponent.vue').default);


/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const store = new Vuex.Store({
    state: {
        myList : [
            { name: "Numero de Muestra", id: 0 },
            { name: "Año de Muestra", id: 1 },
            { name: "ID Muestra", id: 2 }
        ],
    },
    mutations: {
        updateList (state) {
          $store.state.myList = []
        }
      }  
  })

import VueSimpleContextMenu from 'vue-simple-context-menu/src/index.js'
Vue.component('vue-simple-context-menu', VueSimpleContextMenu)
const app = new Vue({
    el: '#app', 
    store : store, 
    data : {        
        columnas : 50,
        filas : 20,
        tabla : [            
        ],
        parametros: {
            muestras : [
                {
                    id : 1,
                    parametro : 'Codigo Muestra'
                }, {
                    id : 3,
                    parametro : 'Número de muestra'
                },{
                    id : 3,
                    parametro : 'Año de muestra'
                },{ 
                    id : 4,
                    parametro : 'Numero de Sub Muestra'
                },{ 
                    id : 5,
                    parametro : 'Numero de Sustituta'
                },{ 
                    id : 6,
                    parametro : 'Numero de Muestra'
                },{ 
                    id : 7,
                    parametro : 'Tipo de Muestra'
                },{ 
                    id : 8,
                    parametro : 'ID de Muestra'
                },{ 
                    id : 9,
                    parametro : 'Empresa Solictante'
                },{ 
                    id : 10,
                    parametro : 'Empresa Contratante'
                },{ 
                    id : 11,
                    parametro : 'Matriz'
                },{ 
                    id : 12,
                    parametro : 'Fecha Muestreo'
                },{ 
                    id : 13,
                    parametro : 'Fecha Prevista'
                },{ 
                    id : 15,
                    parametro : 'Fecha Publicación'
                }
            ],
            grupos : [
                { 
                    id : 14,
                    parametro : 'Numero de Grupo'
                },{ 
                    id : 15,
                    parametro : 'Año Grupo'
                }
            ],
            procesos : [
                {
                    id : 4,
                    parametro : 'Anho de Muestra'
                }, {
                    id : 5,
                    parametro : 'Anho de muestra'
                },{ 
                    id : 6,
                    parametro : 'Numero de Muestra'
                }
            ],
            metodos : [
                { 
                    id : 20,
                    parametro : 'ID Metodo'
                },{ 
                    id : 20,
                    parametro : 'Descripcion del Metodo'
                },{ 
                    id : 20,
                    parametro : 'Nombre Laboratorio'
                },{ 
                    id : 21,
                    parametro : 'Referencia metodo preparacion'
                },{ 
                    id : 22,
                    parametro : 'Referencia metodo analisis'
                },{ 
                    id : 23,
                    parametro : 'Referencia metodo'
                }
            ],
            configuraciones : [
                {
                    id : 1,
                    nombre : 'Reemplazar'
                },{
                    id : 2,
                    nombre : 'Formato Fecha'
                }
            ]
        }
    },
    created: function() {        
        for(var c=0;c<this.columnas;c++) {            
            var prearray = []
            for(var f=0;f<this.filas;f++) {                
                var valor_celda = new Object();
                //valor_celda.valor = "f" +f+" c " + c
                valor_celda.valor = ""
                prearray.push(valor_celda)
            }
            this.tabla.push(prearray);
        }
    },
    methods : {
        inicio_arrastre : function (columna, fila) {
            console.log("toco la columna :" + columna + " y la fila :" + fila + " valor :" + this.tabla[columna][fila].valor)
        },
        fin_drop : function (event) {            
            //console.log("Termino la columna :" + columna + " y la fila :" + fila + " valor :" + this.tabla[columna][fila].valor)
        },
        dragStart:function(event)  {            
            event.dataTransfer.setData("parametro", event.target.dataset.nombre);
            event.dataTransfer.setData("id", event.target.dataset.idParametro);
            //console.log(event)
        },
        dragging:function(event) {            
            //            
        },
        allowDrop:function(event) { 
            //console.log(event)           
            event.preventDefault();
        },
        drop:function(event) {  
            console.log("holi")          
            event.preventDefault();
            //console.log(event)            
            var parametro = event.dataTransfer.getData("parametro");
            var id = event.dataTransfer.getData("id");            
            var columna = event.target.dataset.columna
            var fila = event.target.dataset.fila
            this.tabla[columna][fila].valor = parametro
            this.tabla[columna][fila].id = id
            console.log(event)
            //event.target.innerHTML = "<p>"+data+"</p>";
        },
        handleClick1 (event, item) {
            this.$refs.vueSimpleContextMenu1.showMenu(event, item)
        },
        handleClick2 (event, item) {
        this.$refs.vueSimpleContextMenu2.showMenu(event, item)
        },
        optionClicked1 (event) {
        window.alert(JSON.stringify(event))
        },
        optionClicked2 (event) {
        window.alert(JSON.stringify(event))
        }
    }
});