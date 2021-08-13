<template>
  <div class="reporte">
    <div class="row">
      <div class="col-6">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Nombre Reporte</label>
              <input type="email" v-model="nombre_reporte" class="form-control">
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">Pais</label>
              <select v-model="idPais" @change="getEmpresas" class="selectpicker" title="Seleccion el País" data-live-search="true">
                <option v-for="pais in paises" :key="pais.CDPAIS" :value="pais.CDPAIS">{{pais.NMPAIS}}</option>
              </select>
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">Cliente</label>
              <select v-model="idEmpresa" class="selectpicker" title="Seleccion el cliente" multiple data-actions-box="true" data-live-search="true">
                <option v-for="empresa in empresas" :key="empresa.cdpais" :value="empresa.IDAUXEMPRESA">{{empresa.NMFANTASIA}}</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Tipos de Servicio de Muestra:</label>
            </div>
            <select v-model="idTipoServicios" class="selectpicker" title="Tipo Servicio" data-live-search="true" multiple data-actions-box="true">
              <option v-for="servicio in tipoServicios" :key="servicio.CDUDAMOSTRA02" :value="servicio.CDUDAMOSTRA02">{{servicio.NMUDAMOSTRA02}}</option>
            </select>
            <div class="form-group mt-3">
              <label for="exampleInputEmail1">Formato:</label>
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
                    <p class="text-center"><b>Planilla</b></p>
                  </div>
                  <div class="col-6">
                    <p class="text-center"><b>Nombre de Hoja</b></p>
                  </div>
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" v-model="planilla_xls_1" data-live-search="true" title="Seleccionar Planilla">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_1">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_2" title="Seleccionar Planilla">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_2">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_3" title="Seleccionar Planilla">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_3">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-6">                              
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xls_4" title="Seleccionar Planilla">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>                  
                  <div class="col-6">
                    <input class="form-control" type="text" v-model="nombre_xls_4">
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="csv" role="tabpanel" aria-labelledby="profile-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Planilla: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_csv" title="Seleccionar Planilla">
                        <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Separación de celdas: </b></label>
                  <div class="col-sm-8">
                    <select class="custom-select" v-model="separacion_csv">
                      <option value="1">Coma ","</option>
                      <option value="2">Punto y Coma ";"</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="txt" role="tabpanel" aria-labelledby="contact-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Planilla: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_txt" title="Seleccionar Planilla">
                      <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">{{planilla.nombre_planilla}}</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Separación de celdas: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" v-model="separacion_txt">
                      <option value="1">Comar ","</option>
                      <option value="2">Punto y Coma ";"</option>
                      <option value="3">TAB</option>
                      <option value="4">Palote "|"</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="xml" role="tabpanel" aria-labelledby="contact-tab">
                <div class="form-group row">                                                                                    
                  <label for="colFormLabelSm" class="col-sm-4 col-form-label col-form-label-sm"><b>Planilla: </b></label>
                  <div class="col-sm-8">
                    <select class="selectpicker" multiple data-max-options="1" data-live-search="true" v-model="planilla_xml" title="Seleccionar Planilla">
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
  </div>
</template>

<script>
  export default {
    name : 'reporte',
    data : function() {
      return {
        paises: null,
        idPais: null,
        empresas: null,
        planillas: null,
        idEmpresa: [],
        tipoServicios: null,
        idTipoServicios: [0],
        nombre_reporte: null,
        id_usuario_creo: 1,
        id_usuario_modifico: 1,
        planilla_xls_1 : [],
        planilla_xls_2 : [],
        planilla_xls_3 : [],
        planilla_xls_4 : [],
        nombre_xls_1: null,
        nombre_xls_2: null,
        nombre_xls_3: null,
        nombre_xls_4: null,
        planilla_csv: [],
        separacion_csv: 1,
        planilla_txt: [],
        separacion_txt: 1,
        planilla_xml: []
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
      guardar(id_reporte) {
        let vm = this
        axios.post('api/SetDataReporte', {
          id_reporte : id_reporte,
          nombre_reporte: vm.nombre_reporte,
          id_cliente: vm.idEmpresa,
          id_usuario_creo : vm.id_usuario_creo,
          id_usuario_modifico : vm.id_usuario_modifico,
          id_pais: vm.idPais,
          idTipoServicios: vm.idTipoServicios,
          planilla_xls_1 : vm.planilla_xls_1,
          planilla_xls_2 : vm.planilla_xls_2,
          planilla_xls_3 : vm.planilla_xls_3,
          planilla_xls_4 : vm.planilla_xls_4,
          nombre_xls_1: vm.nombre_xls_1,
          nombre_xls_2: vm.nombre_xls_2,
          nombre_xls_3: vm.nombre_xls_3,
          nombre_xls_4: vm.nombre_xls_4,
          planilla_csv: vm.planilla_csv,
          separacion_csv: vm.separacion_csv,
          planilla_txt: vm.planilla_txt,
          separacion_txt: vm.separacion_txt,
          planilla_xml: vm.planilla_xml
        })
        .then(function (response) {
          vm.empresas = response.data
          vm.$nextTick(() => {
            $('.selectpicker').selectpicker('refresh')
            $("#seguardoReporte").modal("show")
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
        vm.nombre_xls_1 = null
        vm.nombre_xls_2 = null
        vm.nombre_xls_3 = null
        vm.nombre_xls_4 = null
        vm.planilla_csv = []
        vm.planilla_txt = []
        vm.planilla_xml = []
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
            vm.idEmpresa = empresa_string.split(",")
            vm.nombre_reporte = data_reporte[i].nombre_reporte
            if (idTipoServicios == null) {
              vm.idTipoServicios = [0]
            } else {
              vm.idTipoServicios = idTipoServicios.id_tipo_servicios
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
        axios.post('api/GetDataEmpresa', {
          id_pais: this.idPais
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
</script>
