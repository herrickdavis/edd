<template>
  <div class="reporte">
    <div class="row">
      <div class="col-6">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">{{trans.name_report}}</label>
              <input type="email" v-model="nombre_reporte" class="form-control">
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">{{trans.country}}</label>
              <select v-model="idPais" class="selectpicker" :title="trans.select_contry" data-live-search="true">
                <option v-for="pais in paises" :key="pais.CDPAIS" :value="pais.CDPAIS">{{pais.NMPAIS}}</option>
              </select>
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">{{trans.client}}</label>
              <div v-for="(empresa,i) in empresa_seleccionadas" class="alert alert-primary alert-dismissible fade show p-1 pl-3 mb-1" role="alert">
                {{empresa.NMFANTASIA}}
                <button type="button" @click="quitar(empresa,nombre_empresa[i])" class="close p-1" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <!--<select v-model="idEmpresa" class="selectpicker" title="Seleccion el cliente" multiple data-actions-box="true" data-live-search="true">
                <option v-for="empresa in empresas" :key="empresa.cdpais" :value="empresa.IDAUXEMPRESA">{{empresa.NMFANTASIA}}</option>
              </select>-->
              <input type="text" v-model="searchEmpresa" @keyup="getEmpresas" class="form-control">
            </div>
            <div class="list-group">
              <a v-for="(empresa,i) in empresas" href="#" @click="seleccionar(empresa)" class="list-group-item list-group-item-action p-1 pl-3">{{empresa.NMFANTASIA}} ({{empresa.IDAUXEMPRESA}})</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">{{trans.samples_service_types}}:</label>
            </div>
            <select v-model="idTipoServicios" class="selectpicker" title="Tipo Servicio" data-live-search="true" multiple data-actions-box="true">
              <option v-for="servicio in tipoServicios" :key="servicio.CDUDAMOSTRA02" :value="servicio.CDUDAMOSTRA02">{{servicio.NMUDAMOSTRA02}}</option>
            </select>
            <div class="form-group mt-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" v-model="surrugados" >
                <label class="form-check-label" for="defaultCheck1">
                  {{trans.incluir_surrugados}}
                </label>
              </div>
            </div>
            <div class="form-group mt-3">
              <label for="exampleInputEmail1">{{trans.format}}:</label>
            </div>            
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="margin-bottom:10px">
              <li class="nav-item">
                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#xlsx" role="tab" aria-controls="home" aria-selected="true">Excel</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#csv" role="tab" aria-controls="profile" aria-selected="false">CSV</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="contact-tab" data-toggle="tab" href="#txt" role="tab" aria-controls="contact" aria-selected="false">TXT</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="contact-tab" data-toggle="tab" href="#xml" role="tab" aria-controls="contact" aria-selected="false">XML</a>
              </li>
            </ul>            
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="xlsx" role="tabpanel" aria-labelledby="home-tab">
                <div class="form-group row">
                  <div class="col-6">
                    <p class="text-center"><b>{{trans.spreadsheet}}</b></p>
                  </div>
                  <div class="col-6">
                    <p class="text-center"><b>{{trans.sheet_name}}</b></p>
                  </div>
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" v-model="planilla_xls_1" data-live-search="true" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_1">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_2" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_2">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_3" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_3">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_4" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_4">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_5" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_5">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_6" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_6">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_7" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_7">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_8" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_8">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_9" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_9">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_10" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_10">
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="csv" role="tabpanel" aria-labelledby="profile-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>{{trans.spreadsheet}}: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_csv" :title="trans.select_spreadsheet">
                        <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>{{trans.cell_separation}}: </b></label>
                  <div class="col-sm-8">
                    <select class="custom-select" v-model="separacion_csv">
                      <option value="1">{{trans.comma}} ","</option>
                      <option value="2">{{trans.semicolon}} ";"</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="txt" role="tabpanel" aria-labelledby="contact-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>{{trans.spreadsheet}}: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_txt" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>{{trans.cell_separation}}: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" v-model="separacion_txt">
                      <option value="1">{{trans.comma}} ","</option>
                      <option value="2">{{trans.semicolon}} ";"</option>
                      <option value="3">{{trans.tab}}</option>
                      <option value="4">{{trans.stick}} "|"</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="xml" role="tabpanel" aria-labelledby="contact-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Planilla: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xml" :title="trans.select_spreadsheet">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--Modal Cargando-->
    <div class="modal fade" id="ModalLogin" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
          <div class="modal-body d-flex align-items-center justify-content-center">
            <div class="spinner-grow" role="status">
              <span class="sr-only">Loading...</span>
            </div>
            <strong> {{trans.saving}}</strong>
          </div>
        </div>
      </div>
    </div>
    <!-- End Modal-->
  </div>
</template>

<script>
  export default {
    name : 'reporte',
    props: ['trans'],
    data : function() {
      return {
        paises: null,
        idPais: null,
        empresas: null,
        planillas: null,
        empresa_seleccionadas: [],
        idEmpresa: [],
        nombre_empresa: [],
        searchEmpresa: null,
        tipoServicios: null,
        idTipoServicios: [0],
        nombre_reporte: null,
        id_usuario_creo: 1,
        id_usuario_modifico: 1,
        planilla_xls_1 : [],
        planilla_xls_2 : [],
        planilla_xls_3 : [],
        planilla_xls_4 : [],
        planilla_xls_5 : [],
        planilla_xls_6 : [],
        planilla_xls_7 : [],
        planilla_xls_8 : [],
        planilla_xls_9 : [],
        planilla_xls_10 : [],
        nombre_xls_1: null,
        nombre_xls_2: null,
        nombre_xls_3: null,
        nombre_xls_4: null,
        nombre_xls_5: null,
        nombre_xls_6: null,
        nombre_xls_7: null,
        nombre_xls_8: null,
        nombre_xls_9: null,
        nombre_xls_10: null,
        planilla_csv: [],
        separacion_csv: 1,
        planilla_txt: [],
        separacion_txt: 1,
        planilla_xml: [],
        surrugados: false
      }
    },
    mounted() {
      this.$store.state.pagina_reporte = true
      let vm = this
      axios.post('api/GetDataPais', {
      })
      .then(function (response) {
        console.log(response.data)
        vm.paises = response.data
        vm.$nextTick(() => {
          $('.selectpicker').selectpicker('refresh')
        })
      })
      .catch(function (error) {
        console.error(error)
      });

      axios.post('api/GetTipoServicio', {
      })
      .then(function (response) {
        console.log(response.data)
        vm.tipoServicios = response.data
        vm.$nextTick(() => {
          $('.selectpicker').selectpicker('refresh')
        })
      })
      .catch(function (error) {
        console.error(error)
      });

      axios.post('api/GetDataPlanilla', {
      })
      .then(function (response) {
        console.log(response.data)
        vm.planillas = response.data
        vm.$nextTick(() => {
          $('.selectpicker').selectpicker('refresh')
        })
      })
      .catch(function (error) {
        console.error(error)
      });

      
    },
    methods: {
      seleccionar(empresa) {
        this.empresa_seleccionadas.push(empresa)
        this.idEmpresa.push(empresa.IDAUXEMPRESA)
        /*if (this.idEmpresa.includes(empresa.IDAUXEMPRESA)) {

        } else {
          this.idEmpresa.push(empresa.IDAUXEMPRESA)
          this.nombre_empresa.push(empresa.NMFANTASIA)
          this.empresa_seleccionadas.push(empresa)
        } */       
      },
      quitar(empresa,nombre) {
        //console.log(this.nombre_empresa)
        //console.log(i)        
        //this.nombre_empresa = this.nombre_empresa.splice(i,1)
        //this.idEmpresa = this.idEmpresa.splice(i,1)

        //var myArray = [{id:1, name:'Morty'},{id:2, name:'Rick'},{id:3, name:'Anna'}];
        this.$nextTick(() => {
          this.empresa_seleccionadas = this.empresa_seleccionadas.filter((item) => item.NMFANTASIA !== nombre);
          this.idEmpresa = this.idEmpresa.filter((item) => item !== empresa.IDAUXEMPRESA);
          this.nombre_empresa = this.nombre_empresa.filter((item) => item !== nombre);
          console.log(this.idEmpresa)
          console.log(this.nombre_empresa)
        });
        
      },
      guardar(id_reporte) {
        let vm = this
        $('#ModalLogin').modal('show')
        axios.post('api/SetDataReporte', {
          id_reporte : id_reporte,
          nombre_reporte: vm.nombre_reporte,
          id_cliente: vm.idEmpresa,
          id_usuario_creo : vm.id_usuario_creo,
          id_usuario_modifico : vm.id_usuario_modifico,
          id_pais: vm.idPais,
          idTipoServicios: vm.idTipoServicios,
          surrugados : vm.surrugados,
          planilla_xls_1 : vm.planilla_xls_1,
          planilla_xls_2 : vm.planilla_xls_2,
          planilla_xls_3 : vm.planilla_xls_3,
          planilla_xls_4 : vm.planilla_xls_4,
          planilla_xls_5 : vm.planilla_xls_5,
          planilla_xls_6 : vm.planilla_xls_6,
          planilla_xls_7 : vm.planilla_xls_7,
          planilla_xls_8 : vm.planilla_xls_8,
          planilla_xls_9 : vm.planilla_xls_9,
          planilla_xls_10 : vm.planilla_xls_10,
          nombre_xls_1: vm.nombre_xls_1,
          nombre_xls_2: vm.nombre_xls_2,
          nombre_xls_3: vm.nombre_xls_3,
          nombre_xls_4: vm.nombre_xls_4,
          nombre_xls_5: vm.nombre_xls_5,
          nombre_xls_6: vm.nombre_xls_6,
          nombre_xls_7: vm.nombre_xls_7,
          nombre_xls_8: vm.nombre_xls_8,
          nombre_xls_9: vm.nombre_xls_9,
          nombre_xls_10: vm.nombre_xls_10,
          planilla_csv: vm.planilla_csv,
          separacion_csv: vm.separacion_csv,
          planilla_txt: vm.planilla_txt,
          separacion_txt: vm.separacion_txt,
          planilla_xml: vm.planilla_xml
        })
        .then(function (response) {
          vm.empresas = []
          vm.$nextTick(() => {
            $('.selectpicker').selectpicker('refresh')
            //$("#seguardoReporte").modal("show")
            $('#ModalLogin').modal('hide')
          })
        })
        .catch(function (error) {
          console.error(error)
        });
      },
      editarReporte(id_reporte) {
        let vm = this
        vm.planilla_xls_1 = []
        vm.planilla_xls_2 = []
        vm.planilla_xls_3 = []
        vm.planilla_xls_4 = []
        vm.planilla_xls_5 = []
        vm.planilla_xls_6 = []
        vm.planilla_xls_7 = []
        vm.planilla_xls_8 = []
        vm.planilla_xls_9 = []
        vm.planilla_xls_10 = []
        vm.nombre_xls_1 = null
        vm.nombre_xls_2 = null
        vm.nombre_xls_3 = null
        vm.nombre_xls_4 = null
        vm.nombre_xls_5 = null
        vm.nombre_xls_6 = null
        vm.nombre_xls_7 = null
        vm.nombre_xls_8 = null
        vm.nombre_xls_9 = null
        vm.nombre_xls_10 = null
        vm.planilla_csv = []
        vm.planilla_txt = []
        vm.planilla_xml = []
        vm.empresa_seleccionadas = []
        vm.idEmpresa = []
        console.log(id_reporte)
        axios.post('api/GetDataReporte', {
          id_reporte: id_reporte
        })
        .then(function (response) {
          console.log(response)
          vm.idPais = response.data[0].id_pais
          //llamo descargar las empresa
          vm.getEmpresas()
          let data_reporte = response.data
          for(let i in data_reporte) {
            let formato = data_reporte[i].formato
            let id_planilla  = data_reporte[i].id_planilla
            let separacion  = data_reporte[i].separacion
            let nombre  = data_reporte[i].nombre
            let idTipoServicios = null
            if (data_reporte[i].configuracion != null) {
              idTipoServicios = JSON.parse(data_reporte[i].configuracion)
            } else {
              idTipoServicios = null
            }
            
            let empresa_string = data_reporte[i].id_cliente
            //vm.idEmpresa = empresa_string.split(",")
            for(let abc in data_reporte[i].id_cliente) {
              if (i==0) {
                vm.empresa_seleccionadas.push({"IDAUXEMPRESA" : data_reporte[i].abc, "NMFANTASIA" : data_reporte[i].id_cliente[abc]})
                vm.idEmpresa.push(abc)
              }              
            }            

            vm.nombre_reporte = data_reporte[i].nombre_reporte
            if (idTipoServicios == null) {
              vm.idTipoServicios = [0]
            } else {
              vm.idTipoServicios = idTipoServicios.id_tipo_servicios
              vm.surrugados = idTipoServicios.surrugados
            }
            
            console.log(data_reporte[i].nombre_reporte)
            if(formato == "1") {
              let a = parseInt(i) + 1
              vm['planilla_xls_' + eval(data_reporte[i].orden)][0] = ""+ id_planilla
              vm['nombre_xls_' + eval(data_reporte[i].orden)] = nombre
            } else if (formato == "2") {//csv
              vm.planilla_csv[0] = ""+ id_planilla
              vm.separacion_csv = separacion
            } else if (formato == "3") {//txt
              vm.planilla_txt[0] = ""+ id_planilla
              vm.separacion_txt = separacion
            } else if (formato == "4") {//xml
              vm.planilla_xml[0] = "" + id_planilla
            }
          }
          //emito el evento que se finalizo de cargar
          vm.$emit('reporte_cargado')
          vm.$nextTick(() => {
            $('.selectpicker').selectpicker('refresh')
          })
        })
        .catch(function (error) {
          console.error(error)
        });
      },
      getEmpresas() {
        let vm = this
        if(this.searchEmpresa != null && this.searchEmpresa.length < 4) {
          console.log(this.searchEmpresa.length)
        } else {
          if (this.searchEmpresa != null) {
            axios.post('api/GetDataEmpresa', {
              id_pais: this.idPais,
              empresa: this.searchEmpresa
            })
            .then(function (response) {
              vm.empresas = response.data
              vm.$nextTick(() => {
                $('.selectpicker').selectpicker('refresh')
              })
            })
            .catch(function (error) {
              console.error(error)
            });
          }
        }
      }
      
    }
  }
</script>