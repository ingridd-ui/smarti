<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionenseignant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('paievac'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('paievac'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="frm_chetl" role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="modeaffichage_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("year"); ?></label>
                                    <div class="col-md-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $year ?>" id="para_year" name="startdate" class="datepicker no-bd" type="text" placeholder="AAAA">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("month"); ?></label>
                                    <div class="col-md-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $month ?>" id="para_month" name="startdate" class="datepicker no-bd" type="text" placeholder="MM">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="salairevacataire_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('salarylist'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="enseignant_generate_multiple_salary()" type="button" class="btn btn-primary btn-sm"><i class="fa fa-magic"></i> <?php echo $this->lang->line('autogen'); ?></button>
                <button type="button" style="margin-left:5px;" class="btn btn-primary btn-sm" onclick="salary_calculator(this)"><i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newsalaire'); ?></button>
            </div>
            <?php
            if ($displaymode == 'pdf') {
                ?>
                <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                    <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                </div>
                <?php
            } else {
                ?>
                <table class="table table-hover" id="recordset_emp_salary">
                    <thead>
                        <tr>
                            <th class="ac"><input onchange="enseignant_select_or_unselect_all(this)" type="checkbox" /></th>
                            <th>
                                <?php echo $this->lang->line('nompren'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('tel'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('email'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('salairenet'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $n = 0;
                        if ($dataset) {
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td class="ac">
                                        <?php if ($row->isConfirmed) { ?>
                                            -
                                        <?php } else { ?>
                                            <input data-id="<?php echo $row->id; ?>" onchange="enseignant_check_or_uncheck(this)" class="salary" type="checkbox" />
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php echo $row->nompren; ?>
                                    </td>
                                    <td>
                                        <?php echo $row->tel; ?>
                                    </td>
                                    <td>
                                        <?php echo $row->email; ?>
                                    </td>
                                    <td class="ar">
                                        <?php echo gl_format_number($row->montantNet); ?>
                                    </td>
                                    <td class="ac">
                                        <?php if (!$row->isConfirmed) { ?>
                                            <button class='btn btn-xs btn-primary'
                                                    title="<?php echo $this->lang->line('edit'); ?>"
                                                    data-code="<?php echo $row->id; ?>"
                                                    id="edi_sal_<?php echo $row->id; ?>"
                                                    onclick='enseignant_editrecord_salary(this)'>
                                                <i class='fa fa-pencil'></i>
                                            </button>
                                        <?php } ?>
                                        <button onclick="vacbulletin_getbulletinpdf(<?php echo $row->id; ?>)" type="button" class='btn btn-xs btn-info' title="<?php echo $this->lang->line('export_to_pdf'); ?>"> <i class='fa fa-print'></i> </button>
                                    </td>

                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
            ?>
        </div>
    </div>

    <div class="panel-footer ar">
        <div class="btn-group">
            <div class="btn-group">
                <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                    <?php echo $this->lang->line('action'); ?>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    <li><a onclick="conf_enseignant_conf_record_salary()" href="javascript:"><i class="fa fa-thumbs-o-up"></i> <?php echo $this->lang->line('confirm'); ?></a></li>
                    <li><a onclick="conf_enseignant_del_record_salary()" href="javascript:"><i class="fa fa-trash-o"></i> <?php echo $this->lang->line('delete'); ?></a></li>
                </ul>
            </div>
        </div>

    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_bulletin_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('bulletin'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#recordset_emp_salary").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#para_month").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'mm',
                startView: 'months',
                minViewMode: 'months',
                autoclose: true
            });
            $("#para_year").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'yyyy',
                startView: 'years',
                minViewMode: 'years',
                autoclose: true
            });
            $("#modeaffichage_viewmode").select2({allowClear: true});

        }
    });

    function salairevacataire_recherche() {
        var para = "search=1&mm=" + $('#para_month').val() + "&yy=" + $('#para_year').val() + "&modeaffichage=" + $('#modeaffichage_viewmode').val();
        ajaxview("<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul", null, para);
    }

    function vacbulletin_getbulletinpdf(id) {
        try {
            wait();
            $('#etatvente_montant_total').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/rpt_get_bulletin_vacataire_salaire",
                data: {
                    idSalaire: id,
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_bulletin_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
        }
    }

    skipreadyfunction = true;

    function salary_calculator() {
        ajaxpopupform('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul_form')
    }

    function conf_enseignant_del_record_salary(me) {
        if (!$('#recordset_emp_salary .selected-row').length) {
            notify("<?php echo $this->lang->line('noneselectedrow'); ?>", null, "error");
            return false;
        }
        confirmbox("enseignant_del_record_salary()");
    }

    function enseignant_del_record_salary() {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_delete",
                type: "post",
                data: {
                    salary: enseignant_get_selected_salary_row()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
        }
    }

    function conf_enseignant_conf_record_salary(me) {
        if (!$('#recordset_emp_salary .selected-row').length) {
            notify("<?php echo $this->lang->line('noneselectedrow'); ?>", null, "error");
            return false;
        }
        confirmbox("enseignant_conf_record_salary()");
    }

    function enseignant_conf_record_salary() {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_confirm",
                type: "post",
                data: {
                    salary: enseignant_get_selected_salary_row()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
        }
    }

    function enseignant_editrecord_salary(me) {
        var param = "target=" + $(me).attr("data-code");
        ajaxpopupform('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul_edit', false, false, "lg", param);
    }

    function enseignant_select_or_unselect_all(me) {
        if ($(me).is(':checked')) {
            $('#recordset_emp_salary .salary').prop('checked', true).addClass('selected-row');
        } else {
            $('#recordset_emp_salary .salary').prop('checked', false).removeClass('selected-row');
        }
    }

    function enseignant_check_or_uncheck(me) {
        if ($(me).is(':checked')) {
            $(me).addClass('selected-row');
        } else {
            $(me).removeClass('selected-row');
        }
    }

    function enseignant_get_selected_salary_row() {
        var firstime = true, element = '[', str = '';
        $("#recordset_emp_salary .selected-row").each(function () {
            if (!firstime) {
                str = ',';
            } else {
                firstime = false;
            }
            element += str + '{"id":"' + $(this).attr("data-id") + '"}'
        });
        element += ']';

        return element;
    }

    function enseignant_generate_multiple_salary() {
        ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_autogen');
    }


</script>

