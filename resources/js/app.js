/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');
require('bootstrap-select');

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
        reglas : [],
        informaciones: [],
        muestras : null,
        vertical: false,
        num_filas: 20,
        num_columnas: 30,
        opciones : []
    },
    mutations: {
        setMuestras (state, payload) {
            state.muestras = payload.data
        },
        setConfiguraciones (state, payload) {
            state.informaciones = payload.data.informaciones
            state.reglas = payload.data.reglas
        },
        setSeleccion (state, payload) {
            state.fila_seleccionada = payload.fila
            state.fila_columna = payload.columna
        },
        setOpciones (state, payload) {
            state.opciones = payload.data
        },
        setUpdateOpciones (state, payload) {
            state.opciones[payload.fila][payload.columna] = payload.data
        }
      },  
  })

//import VueSimpleContextMenu from 'vue-simple-context-menu/src/index.js'
//Vue.component('vue-simple-context-menu', VueSimpleContextMenu)
const app = new Vue({
    el: '#app', 
    store : store, 
    data : {        
        url : 'http://localhost/generador_edd/public',
        tabla : [            
        ],
        opciones : [],
        fila_seleccionada: null,
        columna_seleccionada: null,
        grupo : null,
        grupo_load : false,
        nombre_planilla: null
    },
    created: function() {        
        
    },
    mounted() {
        let vm = this
        $('#simpleModal').on('show.bs.modal', function (e) {
            let fila = $('#fila_seleccionada').val()
            let columna = $('#columna_seleccionada').val()
            for(var i=0; i<=10; i++) {
                if(i in store.state.opciones[fila][columna]) {
                    if ('i1' in store.state.opciones[fila][columna][i]) {
                        console.log('i1: ' + store.state.opciones[fila][columna][i]['i1'])
                        vm.$refs['i1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['i1']
                    }
                    if ('c1' in store.state.opciones[fila][columna][i]) {
                        console.log('c1: ' +store.state.opciones[fila][columna][i]['c1'])
                        vm.$refs['c1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['c1']
                    }
                    if ('r1' in store.state.opciones[fila][columna][i]) {
                        console.log('r1: ' +store.state.opciones[fila][columna][i]['r1'])
                        vm.$refs['r1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['r1']
                    }
                    if ('i2' in store.state.opciones[fila][columna][i]) {
                        console.log('i2: ' +store.state.opciones[fila][columna][i]['i2'])
                        vm.$refs['i2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['i2']
                    }
                    if ('r2' in store.state.opciones[fila][columna][i]) {
                        console.log('r2: ' +store.state.opciones[fila][columna][i]['r2'])
                        vm.$refs['r2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['r2']
                    }
                    if ('c2' in store.state.opciones[fila][columna][i]) {
                        console.log('c2: ' +store.state.opciones[fila][columna][i]['c2'])
                        vm.$refs['c2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['c2']
                    }
                }
                
                //this.$refs['r1_' + i].value = store.state.opciones[fila][columna]['r1']
                //this.$refs['c1_' + i].value = store.state.opciones[fila][columna]['c1']
                //this.$refs['i2_' + i].value = store.state.opciones[fila][columna]['i2']
                //this.$refs['r2_' + i].value = store.state.opciones[fila][columna]['r2']
                //this.$refs['c2_' + i].value = store.state.opciones[fila][columna]['c2']
            }
        })
        //creo la matriz para almacenar temporalmente las opciones y configuraciones
        let matriz = []
        for(var f=0;f<store.state.num_filas; f++) {
            matriz[f] = []
            for(var c=0;c<store.state.num_columnas; c++) {
                matriz[f][c] = new Object
            }
        }
        this.opciones = matriz
        store.commit('setOpciones',{ data : matriz  });
        axios.post('api/GetDataConfiguracion', {
            grupo: '119/2020',
        })
        .then(function (response) {
            store.commit('setConfiguraciones',{ data : response.data  });
            vm.grupo_load = false
            vm.getGrupo()
        })
        .catch(function (error) {
            vm.grupo_load = false
            console.log(error);
        });
    },
    computed: {
        informaciones() {
            return this.$store.state.informaciones
        }
    },
    methods : {
        guardar() {
            
        },
        almacenar () {
            let fila = this.$refs.fila_seleccionada.value
            let columna = this.$refs.columna_seleccionada.value
            let condicionales = []
            for(var i=1; i<=10; i++) {
                let fila = new Object
                let i1 = this.$refs['i1_' + i].value
                let r1 = this.$refs['r1_' + i].value
                let c1 = this.$refs['c1_' + i].value
                let i2 = this.$refs['i2_' + i].value
                let r2 = this.$refs['r2_' + i].value
                let c2 = this.$refs['c2_' + i].value
                fila['i1'] = i1
                fila['r1'] = r1
                fila['c1'] = c1
                fila['i2'] = i2
                fila['r2'] = r2
                fila['c2'] = c2
                if(!(i1 == "" && r1 == "" && c1 == "" && i2 == "" && r2 == "" && c2 == "")) {
                    condicionales.push(fila) 
                    console.log(condicionales)
                }
            }
            store.commit('setUpdateOpciones',{fila:fila,columna:columna, data:condicionales})
        },
        inicio_arrastre : function (columna, fila) {
            console.log("toco la columna :" + columna + " y la fila :" + fila + " valor :" + this.tabla[columna][fila].valor)
        },
        fin_drop : function (event) {            
            //console.log("Termino la columna :" + columna + " y la fila :" + fila + " valor :" + this.tabla[columna][fila].valor)
        },
        dragStart:function(event)  {            
            event.dataTransfer.setData("nombre", event.target.dataset.nombre);
            event.dataTransfer.setData("id", event.target.dataset.idParametro);
            event.dataTransfer.setData("nombre_tabla", event.target.dataset.nombreTabla);
            event.dataTransfer.setData("categoria", event.target.dataset.categoria);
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
        getGrupo() {
            let vm = this
            vm.grupo_load = true
            axios.post('api/GetDataBatch', {
                grupo: '119/2020',
            })
            .then(function (response) {
                //vm.$store.state.muestras = response.data
                store.commit('setMuestras',{ data : response.data  });
                console.log(vm.$store.state.myList)
                vm.grupo_load = false
                console.log(response);
            })
            .catch(function (error) {
                vm.grupo_load = false
                console.log(error);
            });
        }
    }
});