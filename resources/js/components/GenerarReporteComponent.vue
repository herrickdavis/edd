<template>
  <div class="row">
    <div class="col-7">
        <div class="card box-primary">              
            <div class="card-body">                        
                <div class="form-group row">
                    <div class="col-6">
                        <label class="col-sm-12 col-form-label"><b>{{trans.report}}</b></label>
                        <div class="col-sm-12">
                          <select class="selectpicker" data-live-search="true" v-model="id_reporte" :title="trans.select_report">
                            <option v-for="reporte in reportes" :key="reporte.id" :value="reporte.id">{{reporte.nombre_reporte}}</option>
                          </select>
                        </div>
                    </div>                           
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="col-12">
                            <b>{{trans.filter}}:</b>
                        </div>                                
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-8">
                        <div class="col-sm-12">
                          <select class="selectpicker" v-model="id_filtro_matriz" data-live-search="true" :title="trans.matriz" multiple data-size="6" data-actions-box="true">
                            <option v-for="matriz in matrices" :key="matriz.CDMATRIZ" :value="matriz.CDMATRIZ">{{matriz.NMMATRIZ}}</option>
                          </select>
                        </div>
                    </div>                           
                </div>
                <div class="row" style="padding-left:15px">
                  <div class="col-4">
                    <select class="form-control selectpicker" @change="limpio_filtro" v-model="tipo_filtro">
                        <option value="1">{{trans.num_process}}</option>
                        <option value="2">{{trans.num_grupo}}</option>
                        <option value="3">{{trans.num_muestra}}</option>
                        <option value="4">{{trans.sampling_date}}</option>
                    </select>
                  </div>
                  <!-- numero de proceso -->
                  <div class="col-7" v-if="tipo_filtro==1">
                    <div class="row">
                      <div class="col-6">
                        <input class="form-control" type="text" id="num_grupo" v-model="num_proceso">
                        <small id="emailHelp" class="form-text text-muted">{{trans.num_process}}</small>
                      </div>
                      <div class="col-6">
                        <input class="form-control" type="text" id="num_anho" value="2020" v-model="num_anho">
                        <small id="emailHelp" class="form-text text-muted">{{trans.year}}</small>
                      </div>
                    </div>
                  </div>
                  
                  <!-- numero de grupo -->
                  <div class="col-7" v-else-if="tipo_filtro==2">
                    <div class="row">
                      <div class="col-6">
                        <input class="form-control" type="text" id="num_grupo" v-model="num_grupo">
                        <small id="emailHelp" class="form-text text-muted">{{trans.num_grupo}}</small>
                      </div>
                      <div class="col-6">
                        <input class="form-control" type="text" id="num_anho" value="2020" v-model="num_anho">
                        <small id="emailHelp" class="form-text text-muted">{{trans.year}}</small>
                      </div>
                    </div>
                  </div>

                  <!-- numero de muestra -->
                  <div class="col-7" v-else-if="tipo_filtro==3">
                    <div class="row">
                      <div class="col-8">
                        <input class="form-control" type="text" id="num_grupo" v-model="num_muestra">
                        <small id="emailHelp" class="form-text text-muted">{{trans.sample_bar_code}}</small>
                      </div>
                    </div>
                  </div>

                  <!-- Fecha Muestreo -->
                  <div class="col-7" v-else>
                      <div class="input-daterange row" id="datepicker">
                          <div class="col-6">
                              <input class="form-control" type="text" id="fecha_desde" v-model="fecha_desde" name="start">
                              <small id="emailHelp" class="form-text text-muted">{{trans.from}} (Ej. 2020-01-01)</small>
                          </div>
                          <div class="col-6">
                              <input class="form-control" type="text" id="fecha_hasta" v-model="fecha_hasta" name="end">
                              <small id="emailHelp" class="form-text text-muted">{{trans.to}} (Ej. 2020-02-29)</small>
                          </div>
                      </div>                                
                  </div>                            
                </div>
                <div class="row mt-3" style="padding-left:15px"> 
                    <div class="col-sm-3">
                        <button class="btn btn-primary btn-block" id="btn-generar" v-on:click="enviar">
                            <div v-if="cargando" class="spinner-border spinner-border-sm text-light" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            {{trans.generate}}
                        </button>
                    </div>
                </div>                        
            </div>
        </div>
    </div>
    <div class="col-5">                
        <div class="card box-primary">              
            <div class="card-body">
                <p><b>{{trans.download}}</b></p>
                <button class="btn btn-success" @click="descargar('xlsx')" v-bind:disabled="!xls">
                  <div v-if="descargando" class="spinner-border spinner-border-sm" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                  <i v-else class="fas fa-download fa-fw"></i>
                  XLSX
                </button>
                <button class="btn btn-success" @click="descargar('csv')" v-bind:disabled="!csv">
                  <div v-if="descargando" class="spinner-border spinner-border-sm" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                  <i v-else class="fas fa-download fa-fw"></i> 
                  CSV
                </button>
                <button class="btn btn-success" @click="descargar('txt')" v-bind:disabled="!txt">
                  <div v-if="descargando" class="spinner-border spinner-border-sm" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                  <i v-else class="fas fa-download fa-fw"></i> 
                  TXT
                </button>
                <button class="btn btn-success" @click="descargar('xml')" v-bind:disabled="!xml">
                  <div v-if="descargando" class="spinner-border spinner-border-sm" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                  <i v-else class="fas fa-download fa-fw"></i> 
                  XML</button>
            </div>                  
        </div>
    </div>            
  </div>
</template>

<script>
  export default {
    name : 'reporte',
    props: ['trans'],
    data : function() {
      return {
        xls: false,
        csv: false,
        txt: false,
        xml: false,
        tipo_filtro: "1",
        nombre_archivo_xlsx: null,
        nombre_archivo_csv: null,
        nomre_archivo_txt: null,
        nombre_archivo_xml: null,
        reportes: null,
        matrices: null,
        id_reporte: null,
        id_filtro_matriz: [],
        num_grupo: null,
        num_proceso: null,
        num_muestra: null,
        num_anho: null,
        tipo_fecha: 1,
        fecha_desde: null,
        fecha_hasta: null,
        cargando: false,
        descargando: false
      }
    },
    mounted() {
      let vm = this
      this.$store.state.pagina_generar = true
      axios.post('api/GetDataReporte', {
      })
      .then(function (response) {
        console.log(response.data)
        vm.reportes = response.data
        vm.$nextTick(() => {
          $('.selectpicker').selectpicker('refresh')
        })
      })
      .catch(function (error) {
        console.error(error)
      });

      axios.post('api/GetDataMatriz', {
      })
      .then(function (response) {
        console.log(response.data)
        vm.matrices = response.data
        vm.$nextTick(() => {
          $('.selectpicker').selectpicker('refresh')
        })
      })
      .catch(function (error) {
        console.error(error)
      });
    },
    methods: {
      limpio_filtro(){
        this.fecha_desde = null
        this.fecha_hasta = null
        this.num_grupo = null
        this.num_proceso = null
        this.num_muestra = null
      },
      enviar() {
        let vm = this
        this.cargando = true
        this.xls = false,
        this.csv = false,
        this.txt = false,
        this.xml = false,
        axios.post('api/GetReporte', {
          id_reporte: this.id_reporte,
          num_grupo: this.num_grupo,
          num_proceso: this.num_proceso,
          num_muestra: this.num_muestra,
          num_anho: this.num_anho,
          tipo_fecha: this.tipo_fecha,
          fecha_desde: this.fecha_desde,
          fecha_hasta: this.fecha_hasta,
          id_filtro_matriz : this.id_filtro_matriz
        })
        .then(function (response) {
          vm.cargando = false
          let archivos = response.data.split(";")
          console.log(archivos)
          for (let i in archivos) {
            let pre_tipo = archivos[i].split(".")
            let tipo = pre_tipo[pre_tipo.length-1]
            console.log(tipo)
            if(tipo == "xlsx") {
              vm.xls = true
              vm.nombre_archivo_xlsx = archivos[i]
            } else if(tipo == "csv") {
              vm.csv = true
              vm.nombre_archivo_csv = archivos[i]
            } else if(tipo == 'txt') {
              vm.txt = true
              vm.nombre_archivo_txt = archivos[i]
            } else {
              vm.xml = true
              vm.nombre_archivo_xml = archivos[i]
            }
          }
        })
        .catch(function (error) {
          vm.cargando = false
          console.error(error)
        });
      },
      descargar(tipo_archivo) {
        let vm = this
        vm.descargando = true
        let nombre_archivo = ""
        if(tipo_archivo == "xlsx") {
          nombre_archivo = vm.nombre_archivo_xlsx
        } else if(tipo_archivo == "csv") {
          nombre_archivo = vm.nombre_archivo_csv
        } else if(tipo_archivo == "txt") {
          nombre_archivo = vm.nombre_archivo_txt
        } else {
          nombre_archivo = vm.nombre_archivo_xml
        }
        axios({
          url : 'api/DownloadReporte',
          method: 'POST',
          responseType: 'blob',
          data: {
            nombre_archivo: nombre_archivo
          }
        })
        .then(function (response) {
          vm.descargando = false
          console.log(response)
          let blob = new Blob([response.data], { type: response.data.type })
          let link = document.createElement('a')
          link.href = window.URL.createObjectURL(blob)
          //let pre_ruta_archivo = vm.ruta_archivo.split("/")
          //let nombre_archivo = pre_ruta_archivo[pre_ruta_archivo.length - 1]
          link.download = nombre_archivo
          link.click()
        })
        .catch(function (error) {
          vm.descargando = false
          console.error(error)
        });
      }
    },
  }
</script>
