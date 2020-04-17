
<style>
    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }



</style>
<form id="form_sms_send_to" data-current-step="0" class="form-horizontal">
    <div class="row">
        <div class="col-md-12">
            <div id="sms_send_to_steps" data-target="00" class="panel widget">
                <div class="panel-heading vd_bg-grey">
                    <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('MESSAGERIE'); ?></h3>
                    <div class="vd_panel-menu">
                        <div class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/etudiant_new')" > <i class="fa fa-refresh"></i> </div>
                        <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                        <div onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                    </div>
                </div>
                <div class="panel-body-list">

                    <div class="form-wizard condensed" id="wizard-3">
                        <ul class="nav nav-pills nav-justified">
                            <li id="step_header_0" class="active"><a href="javascript:" onclick="move_step_to(0)">
                                    <div class="menu-icon"> 1 </div>
                                    <?php echo $this->lang->line('sourcecontact'); ?> </a></li>
                            <li id="step_header_1"  class=""><a  href="javascript:" >
                                    <div class="menu-icon"> 2 </div>
                                    <?php echo $this->lang->line('search'); ?> </a></li>
                            <li id="step_header_2"  class=""><a href="javascript:" >
                                    <div class="menu-icon"> 3 </div>
                                    <?php echo $this->lang->line('contact'); ?> </a></li>
                        </ul>
                        <div class="tab-content no-bd pd-10">
                            <div id="sms_send_to_step_0" class="tab-pane active">
                                <div class="jumbotron">
                                    <div class="form-group">
                                        <div class="col-sm-7 controls">
                                             <div class="vd_radio radio-success">
                                                <input value="personnel" name="option" id="opt_personnel" type="radio">
                                                <label for="opt_personnel"><?php echo $this->lang->line("personnel"); ?></label>
                                            </div>
                                            <div class="vd_radio radio-success">
                                                <input checked="checked"  value="etudiant" name="option" id="opt_etudiant" type="radio">
                                                <label for="opt_etudiant"><?php echo $this->lang->line("etudiant"); ?></label>
                                            </div>
                                            <div class="vd_radio radio-success">
                                                <input value="etudiantnonjrs" name="option" id="opt_etudiantnonjrs" type="radio">
                                                <label for="opt_etudiantnonjrs"><?php echo $this->lang->line("etudiantnonjrs"); ?></label>
                                            </div>
                                            <div class="vd_radio radio-success">
                                                <input value="biblio" name="option" id="opt_biblio" type="radio">
                                                <label for="opt_biblio"><?php echo $this->lang->line("biblio"); ?></label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="sms_send_to_step_1" class="tab-pane">

                            </div>
                            <div id="sms_send_to_step_2" class="tab-pane">
                            </div>
                            <div class="form-actions wizard mgtp-20">
                                <div class="row mgbt-xs-0">
                                    <div class="col-xs-6"> <a href="javascript:" id="btn_incript_step_prevews" onclick="move_step_to($('#form_sms_send_to').attr('data-current-step') - 1)" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                    <div class="col-xs-6 text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to($('#form_sms_send_to').attr('data-current-step') * 1 + 1)" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Panel Widget --> 
        </div>
        <!-- col-md-12 --> 
    </div>
</form>



<script type="text/javascript">
    var ajax_img_data = null;

    $(document).ready(function () {
        

        $("#form_sms_send_to").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {
            $("#rediirect_option").bootstrapSwitch();

            $("select").select2({allowClear: true});
            clear_select2error();

            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        }
    });

    function move_step_to(rowIndex) {

        var curr = $("#form_sms_send_to").attr("data-current-step");
        var opt = $("input[name=option]:checked").val();

        if (!$("#form_sms_send_to").validationEngine("validate")) {
            return 0;
        }

        if (rowIndex < 0) {
            rowIndex = 0;
        }

        if (rowIndex == 1 && curr == 0) {
            switch (opt) {
                case 'personnel':
                    get_list_personnel(curr, rowIndex);
                    break;
                case 'etudiant':
                    get_etudiant_search_para();
                    break;
                case 'etudiantnonjrs':
                    get_rappeletudiantnonjrs_search_para();
                    break;
                case 'biblio':
                    get_biblio_search_para();
                    break;
                default:
                    break;
            }
            return 0;
        }
        if(rowIndex == 2 && curr == 1){
            switch (opt) {
                case 'etudiant':
                    get_etudiant_liste();
                     break;
                case 'etudiantnonjrs':
                    get_rappeletudiantnonjrs();
                    break;
                case 'biblio':
                    get_bibilio_livre_non_retourner();
                    break;
                default:
                    break;
            }
            return 0;
        }
        
        if(rowIndex > 3){
            rowIndex = 3;
        }
        
        if(curr == 2 && rowIndex ==3 ){
            get_selected_number();
            return 0;
        }
        
        if(rowIndex < curr ){
            $("#sms_send_to_step_"+curr).removeClass("active");
            $("#step_header_"+curr).removeClass("active");

            $("#sms_send_to_step_0").addClass("active");
            $("#step_header_0").addClass("active");

            $("#form_sms_send_to").attr("data-current-step", 0);
            $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
            $("#btn_incript_step_next").attr("class", "btn vd_btn next");
            return 0;
        }

    }
    function get_bibilio_livre_non_retourner(curr, rowIndex) {
        $('#sms_send_to_step_2').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            data:{
                r_dd: $('#sms_dateretourprevu_startdate').val(),
                r_df: $('#sms_dateretourprevu_enddate').val(),
                e_dd: $('#sms_dateemprunt_startdate').val(),
                e_df: $('#sms_dateemprunt_enddate').val()
            },
            url: "<?php echo base_url() . 'messagerie/get_bibilio_livre_non_retourner'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_2').append(result.view);

                    $("#sms_send_to_step_1").removeClass("active");
                    $("#step_header_1").removeClass("active");

                    $("#sms_send_to_step_2").addClass("active");
                    $("#step_header_2").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 2);
                    $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");

                    var oTable = $("#dt_sms_search_result").dataTable({
                        "language": {
                            "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                        "iDisplayLength": 10,
                        "aLengthMenu": [10, 25, 50, 100, 10000000],
                        "sPaginationType": "full_numbers"
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function get_biblio_search_para(curr, rowIndex) {
        $('#sms_send_to_step_1').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            url: "<?php echo base_url() . 'messagerie/get_biblio_search_para'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_1').append(result.view);

                    $("#sms_send_to_step_0").removeClass("active");
                    $("#step_header_0").removeClass("active");

                    $("#sms_send_to_step_1").addClass("active");
                    $("#step_header_1").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 1);
                    $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn next");
                    
                    $('#sms_send_to_step_1 select').select2({allowClear: true});

                    $(".datepicker").datepicker({
                        language: '<?php echo $this->session->userdata('language'); ?>',
                        format: 'dd/mm/yyyy',
                        autoclose: true
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function get_rappeletudiantnonjrs(){
        $('#sms_send_to_step_2').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            data:{
                annee: $('#sms_e_annee').val(),
                filiere: $('#sms_e_filiere').val(),
                niveau: $('#sms_e_niveau').val(),
                soldesup: accounting.unformat($('#sms_soldesup').val()),
                soldeinf: accounting.unformat($('#soldeinf').val())
            },
            url: "<?php echo base_url() . 'messagerie/get_rappeletudiantnonjrs'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_2').append(result.view);

                    $("#sms_send_to_step_1").removeClass("active");
                    $("#step_header_1").removeClass("active");

                    $("#sms_send_to_step_2").addClass("active");
                    $("#step_header_2").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 2);
                    $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");

                    var oTable = $("#dt_sms_search_result").dataTable({
                        "language": {
                            "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                            "iDisplayLength": 10,
                            "aLengthMenu": [10, 25, 50, 100, 10000000],
                            "sPaginationType": "full_numbers"
                    });
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function get_rappeletudiantnonjrs_search_para(curr, rowIndex) {
        $('#sms_send_to_step_1').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            url: "<?php echo base_url() . 'messagerie/get_rappeletudiantnonjrs_search_para'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_1').append(result.view);

                    $("#sms_send_to_step_0").removeClass("active");
                    $("#step_header_0").removeClass("active");

                    $("#sms_send_to_step_1").addClass("active");
                    $("#step_header_1").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 1);
                    $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn next");
                    
                    $('#sms_send_to_step_1 select').select2({allowClear: true});

                    $(".datepicker").datepicker({
                        language: '<?php echo $this->session->userdata('language'); ?>',
                        format: 'dd/mm/yyyy',
                        autoclose: true
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function get_etudiant_search_para(curr, rowIndex) {
        $('#sms_send_to_step_1').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            url: "<?php echo base_url() . 'messagerie/get_etudiant_search_para'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_1').append(result.view);

                    $("#sms_send_to_step_0").removeClass("active");
                    $("#step_header_0").removeClass("active");

                    $("#sms_send_to_step_1").addClass("active");
                    $("#step_header_1").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 1);
                    $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn next");
                    
                    $('#sms_send_to_step_1 select').select2({allowClear: true});

                    $(".datepicker").datepicker({
                        language: '<?php echo $this->session->userdata('language'); ?>',
                        format: 'dd/mm/yyyy',
                        autoclose: true
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function get_etudiant_liste(curr, rowIndex) {
        $('#sms_send_to_step_2').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            data:{
                annee: $('#sms_annee').val(),
                filiere: $('#sms_filiere').val(),
                niveau: $('#sms_niveau').val()
            },
            url: "<?php echo base_url() . 'messagerie/get_etudiant_liste'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_2').append(result.view);

                    $("#sms_send_to_step_1").removeClass("active");
                    $("#step_header_1").removeClass("active");

                    $("#sms_send_to_step_2").addClass("active");
                    $("#step_header_2").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 2);
                    $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");

                    var oTable = $("#dt_sms_search_result").dataTable({
                        "language": {
                            "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                        "iDisplayLength": 10,
                        "aLengthMenu": [10, 25, 50, 100, 10000000],
                        "sPaginationType": "full_numbers"
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function get_list_personnel(curr, rowIndex) {
        $('#sms_send_to_step_2').empty();
        wait();
        $.ajax({
            type: "POST",
            async: false,
            url: "<?php echo base_url() . 'messagerie/get_list_personnel'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    $('#sms_send_to_step_2').append(result.view);

                    $("#sms_send_to_step_0").removeClass("active");
                    $("#step_header_0").removeClass("active");

                    $("#sms_send_to_step_2").addClass("active");
                    $("#step_header_2").addClass("active");

                    $("#form_sms_send_to").attr("data-current-step", 2);
                    $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
                    $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");

                    var oTable = $("#dt_sms_search_result").dataTable({
                        "language": {
                            "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                            "iDisplayLength": 10,
                            "aLengthMenu": [10, 25, 50, 100, 10000000],
                            "sPaginationType": "full_numbers"
                    });
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function select_or_unselect_row(me){
        if($(me).is(':checked')){
            tel = $(me).parents('tr').find('.tel').val();
            $(me).parents('tr').find('.tel').prop('disabled',false).val(format_phone_no_(tel));
        } else {
            $(me).parents('tr').find('.tel').prop('disabled',true);
        }
    }
    
    function format_phone_no_(no) {
        var indi = "<?php echo $sms_telindicateur; ?>"
        n = indi.length;
        no = no.replace(/\D+/g, '');
        i = no.substr(0,n);
        if(indi !==i){
            no = indi + no;
        }
        return no;
    }
    
    function get_selected_number() {
        var oTable = $("#dt_sms_search_result").DataTable();
        //oTable.page.len(1000).draw();

        var list_sms = '';
        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked") && $(this).attr("value") !== 'undefined' && $(this).parents('tr').find('.tel').val() !=='') {
                list_sms += $(this).parents('tr').find('.tel').val() + ', ';
            }
        });

        $('#sms_msg_send_to').val(rtrim(list_sms, ','));
        closepopupform();

    }

</script>

