/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');
//fontawesome
require('./all.js');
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

Vue.component('crear-reporte', require('./components/CrearReporteComponent.vue').default);
Vue.component('generar-reporte', require('./components/GenerarReporteComponent.vue').default);
Vue.component('equivalente', require('./components/EquivalenteComponent.vue').default);
Vue.component('mapeo', require('./components/MapeoComponent.vue').default);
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
        vertical: true,
        num_filas: 20,
        num_columnas: 60,
        opciones : [],
        opciones_controles : [],
        tabla: null,
        tabla_equivalente: null,
        pagina_planilla: false,
        pagina_reporte: false,
        pagina_generar: false,
        mostrar_equivalente: false,
        mostrar_mapeo: false,
        mostrar_planilla: true,
        planillas: null,
        reportes: null,
        tipo_control: false,
        editando: false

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
        setOpcionesControles (state, payload) {
          state.opciones_controles = payload.data
      },
        setOpciones (state, payload) {
            state.opciones = payload.data
        },
        setUpdateOpciones (state, payload) {
            state.opciones[payload.fila][payload.columna] = payload.data
        },
        setUpdateOpcionesControles (state, payload) {
            state.opciones_controles[payload.fila][payload.columna] = payload.data
        },
        setTabla (state, payload) {
            state.tabla = payload.data
        },
        setTablaEquivalente (state, payload) {
            state.tabla_equivalente = payload.data
        },
        setOrientacion (state, payload) {
            state.vertical = payload.data
        },
        setPlanillas (state, payload) {
            state.planillas = payload.data
        },
        setReportes (state, payload) {
            state.reportes = payload.data
        }
      },  
  })

const app = new Vue({
    el: '#app', 
    store : store, 
    data : {        
        url : 'http://localhost/generador_edd/public',
        cargando_planilla: false,
        cargando_reporte: false,
        tabla : [            
        ],
        opciones : [],
        fila_seleccionada: null,
        columna_seleccionada: null,
        grupo : null,
        grupo_load : false,
        nombre_planilla: null,
        ori: 'V',
        id_planilla: [],
        id_reporte: [],
        paises: [],
        empresas: [],
        id_pais: [],
        buscaempresa : null,
        id_empresa: [],
        tipo_equivalente: "1",
        condicional_fila : 5        
    },
    created: function() {        
        
    },
    mounted() {
        let vm = this
        $('#simpleModal').on('hidden.bs.modal', function (e) {
            for(var i=0; i<50; i++) {
                vm.$refs['i1_' + eval(i+1)].value = ""
                vm.$refs['c1_' + eval(i+1)].value = ""
                vm.$refs['r1_' + eval(i+1)].value = ""
                vm.$refs['i2_' + eval(i+1)].value = ""
                vm.$refs['r2_' + eval(i+1)].value = ""
                vm.$refs['c2_' + eval(i+1)].value = ""
            }
        })

        $('#simpleModal').on('show.bs.modal', function (e) {
            if(!store.state.tipo_control) {
              let fila = $('#fila_seleccionada').val()
              let columna = $('#columna_seleccionada').val()
              for(var i=0; i<50; i++) {
                  if(i in store.state.opciones[fila][columna]) {
                      if ('info01' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['i1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['info01']
                      }
                      if ('campo1' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['c1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['campo1']
                      }
                      if ('regla1' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['r1_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['regla1']
                      }
                      if ('info02' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['i2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['info02']
                      }
                      if ('regla2' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['r2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['regla2']
                      }
                      if ('campo2' in store.state.opciones[fila][columna][i]) {
                          vm.$refs['c2_' + eval(i+1)].value = store.state.opciones[fila][columna][i]['campo2']
                      }
                  }
              }
            } else {
              let fila = $('#fila_seleccionada').val()
              let columna = $('#columna_seleccionada').val()
              for(var i=0; i<50; i++) {
                  if(i in store.state.opciones_controles[fila][columna]) {
                      if ('info01' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['i1_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['info01']
                      }
                      if ('campo1' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['c1_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['campo1']
                      }
                      if ('regla1' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['r1_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['regla1']
                      }
                      if ('info02' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['i2_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['info02']
                      }
                      if ('regla2' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['r2_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['regla2']
                      }
                      if ('campo2' in store.state.opciones_controles[fila][columna][i]) {
                          vm.$refs['c2_' + eval(i+1)].value = store.state.opciones_controles[fila][columna][i]['campo2']
                      }
                  }
              }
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

        let matriz2 = []
        for(var f=0;f<store.state.num_filas; f++) {
            matriz2[f] = []
            for(var c=0;c<store.state.num_columnas; c++) {
                matriz2[f][c] = new Object
            }
        }
        this.opciones = matriz
        store.commit('setOpciones',{ data : matriz  });
        this.opciones_controles = matriz
        store.commit('setOpcionesControles',{ data : matriz2  });
        axios.post('api/GetDataConfiguracion', {
            grupo: '119/2020',
        })
        .then(function (response) {
            store.commit('setConfiguraciones',{ data : response.data  });
            //vm.grupo_load = false
            //vm.getGrupo()
        })
        .catch(function (error) {
            vm.grupo_load = false
            console.log(error);
        });

        axios.post('api/GetDataPlanilla', {
        })
        .then(function (response) {
            store.commit('setPlanillas',{ data : response.data  });
            vm.$nextTick(() => {
                $('.selectpicker').selectpicker('refresh')
            })
        })
        .catch(function (error) {
            console.log(error);
        });

        axios.post('api/GetDataReporte', {
        })
        .then(function (response) {
            store.commit('setReportes',{ data : response.data  });
            vm.$nextTick(() => {
                $('.selectpicker').selectpicker('refresh')
            })
        })
        .catch(function (error) {
            console.log(error);
        });

        axios.post('api/GetDataPais', {
        })
        .then(function (response) {
            vm.paises = response.data
            vm.$nextTick(() => {
                $('.selectpicker').selectpicker('refresh')
            })
        })
        .catch(function (error) {
            console.log(error);
        });
    },
    computed: {
        informaciones() {
            return this.$store.state.informaciones
        },
        planillas() {
            return this.$store.state.planillas
        },
        reportes() {
            return this.$store.state.reportes
        }
    },
    methods : {
        eliminar() {
          axios.delete('api/SetDataPlanilla/' + this.id_planilla[0])
        },
        guardarReporte() {
            this.$refs.crearReporte.guardar(this.id_reporte);
        },
        guardar() {
            let data_tabla = store.state.tabla.getJson()
            let data_equivalencia = store.state.tabla_equivalente.getJson()
            let opciones = store.state.opciones
            let opciones_controles = store.state.opciones_controles
            let merge = store.state.tabla.getMerge()
            let style = store.state.tabla.getStyle()
            let comentarios = store.state.tabla.getComments()
            let orientacion = ''
            if(store.state.vertical == true) {
                orientacion = 'V'
            } else {
                orientacion = 'H'
            }
            
            axios.post('api/SetDataPlanilla', {
                id_planilla: this.id_planilla,
                nombre_planilla: this.nombre_planilla,
                id_usuario: 1,
                id_usuario_modifico: 1,
                activo: 'S',
                data: data_tabla,
                data_equivalente : data_equivalencia,
                opciones: opciones,
                opciones_controles: opciones_controles,
                merge: merge,
                style: style,
                orientacion: orientacion,
                comentarios: comentarios
            })
            .then(function (response) {
                console.log(response)
                $("#guardar").modal('hide')
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        masfilas () {
              this.$refs['fila'+this.condicional_fila].classList.value = ''
              console.log(this.$refs)
              this.condicional_fila = this.condicional_fila + 1
        },
        almacenar () {
            let fila = this.$refs.fila_seleccionada.value
            let columna = this.$refs.columna_seleccionada.value
            let condicionales = []
            for(var i=1; i<=50; i++) {
                let fila = new Object
                let i1 = this.$refs['i1_' + i].value
                let r1 = this.$refs['r1_' + i].value
                let c1 = this.$refs['c1_' + i].value
                let i2 = this.$refs['i2_' + i].value
                let r2 = this.$refs['r2_' + i].value
                let c2 = this.$refs['c2_' + i].value
                fila['info01'] = i1
                fila['regla1'] = r1
                fila['campo1'] = c1
                fila['info02'] = i2
                fila['regla2'] = r2
                fila['campo2'] = c2
                if(!(i1 == "" && r1 == "" && c1 == "" && i2 == "" && r2 == "" && c2 == "")) {
                    condicionales.push(fila)
                }
            }
            if (store.state.tipo_control) {
              console.log(condicionales)
              store.commit('setUpdateOpcionesControles',{fila:fila,columna:columna, data:condicionales})
              let celda = this.getCelda(columna,fila)
              if(0 in condicionales) {
                  if(eval(condicionales[0]['info01']-1) in store.state.informaciones) {
                      store.state.tabla.setComments(celda,store.state.informaciones[condicionales[0]['info01']-1].nombre)
                  } else {
                      store.state.tabla.setComments(celda,'Constante')
                  }
              } else {
                  store.state.tabla.setComments(celda,null)
              }
            } else {
              store.commit('setUpdateOpciones',{fila:fila,columna:columna, data:condicionales})
              let celda = this.getCelda(columna,fila)
              if(0 in condicionales) {
                  if(eval(condicionales[0]['info01']-1) in store.state.informaciones) {
                      store.state.tabla.setComments(celda,store.state.informaciones[condicionales[0]['info01']-1].nombre)
                  } else {
                      store.state.tabla.setComments(celda,'Constante')
                  }
              } else {
                  store.state.tabla.setComments(celda,null)
              }
            }
            $("#simpleModal").modal('hide')

        },        
        editar_planilla() {
            let vm = this
            let id_planilla = this.id_planilla
            this.cargando_planilla = true
            store.state.planillas.forEach((item, index) => {
              if (item.id == id_planilla) {
                vm.nombre_planilla = store.state.planillas[index]['nombre_planilla']
                return false
              }
            })

            axios.post('api/GetDataPlanilla', {
                id_planilla: id_planilla,
            })
            .then(function (response) {
                vm.cargando_planilla = false
                var obj = JSON.parse(response.data[0].opciones);                
                //antes de colocar la informacion borro todo
                //20 filas  //40 columnas
                for(let i=0;i<20;i++) {
                  for(let n=0;n<40;n++) {
                    store.state.opciones[i][n] = {}
                  }
                }
                
                //coloco la informacion
                store.state.tabla.setData(obj.data)
                var equi = JSON.parse(response.data[0].equivalentes)
                let equivalentes = []
                if ("equivalentes" in response.data[0]){
                    for (let i in equi) {
                        equivalentes.push(equi[i])
                    }
                    store.state.tabla_equivalente.setData(equivalentes)
                }
                //coloco los comentarios
                for(let i in obj.comentarios) {
                    store.state.tabla.setComments(i,obj.comentarios[i])
                }
                //coloco los estilos
                store.state.tabla.setStyle(obj.style)
                for (let i in obj.condicionales) {
                    for (let a in obj.condicionales[i]) {
                        let columna = obj.condicionales[i][a].columna
                        let fila = obj.condicionales[i][a].fila
                        //console.log(obj.condicionales[i][a].columna)
                        store.commit('setUpdateOpciones',{fila:fila,columna: columna,data: obj.condicionales[i]})
                    }
                }
                
                for (let i in obj.condicionales_controles) {
                  for (let a in obj.condicionales_controles[i]) {
                      let columna = obj.condicionales_controles[i][a].columna
                      let fila = obj.condicionales_controles[i][a].fila
                      //console.log(obj.condicionales[i][a].columna)
                      store.commit('setUpdateOpcionesControles',{fila:fila,columna: columna,data: obj.condicionales_controles[i]})
                  }
              }
                $("#buscarPlantilla").modal('hide')
                vm.$nextTick(() => {
                    $('.selectpicker').selectpicker('refresh')
                })
                store.state.editando = true
            })
            .catch(function (error) {
                vm.cargando_planilla = false
                console.log(error);
            });
        },
        editar_reporte() {
            this.cargando_reporte = true
            this.$refs.crearReporte.editarReporte(this.id_reporte);
        },
        ver_plantilla() {
            store.state.mostrar_equivalente = false
            store.state.mostrar_mapeo = false
            store.state.mostrar_planilla = true
        },
        reporteCargado() {
            this.cargando_reporte = false
            $("#buscarReporte").modal('hide')
        },
        equivalente() {
            store.state.mostrar_equivalente = true
            store.state.mostrar_mapeo = false
            store.state.mostrar_planilla = false
            /*if(this.id_empresa.length == 0) {
                $("#equivalente").modal("show")
            }*/
        },
        mapeo_analitos() {
            store.state.mostrar_equivalente = false
            store.state.mostrar_mapeo = true
            store.state.mostrar_planilla = false
        },
        getempresa() {
            let vm = this
            if(vm.buscaempresa.length > 3) {
                axios.post('api/GetDataEmpresa', {
                    id_pais: vm.id_pais,
                    empresa: vm.buscaempresa
                })
                .then(function (response) {
                    console.log(response)
                    vm.empresas = response.data
                })
                .catch(function (error) {
                    console.log(error);
                });
            }
        },
        get_equivalentes() {
            let vm = this
            axios.post('api/GetDataEquivalente', {
                id_empresa: vm.id_empresa,
                tipo_equivalente : vm.tipo_equivalente
            })
            .then(function (response) {
                store.state.tabla_equivalente.setData(response.data)
                $("#equivalente").modal("hide")
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        setOrientacion() {
            if(this.ori == "V") {
                store.commit('setOrientacion',{data: true})
                $("#orientacion").modal('hide')
            } else {
                store.commit('setOrientacion',{data: false})
                $("#orientacion").modal('hide')
            }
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
        },
        getCelda(x,y) {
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
            }  
            return celda
          }
    }
});
