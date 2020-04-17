<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('plancomptable'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('classe'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('parametrage'); ?>
    </h1>
    <form class="form-horizontal" id="frm_parametrage">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-gears"></i> 
                    </span><?php echo $this->lang->line('correspondancecompte') . ' / ' . $this->lang->line('planecriture'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/parametrage')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div style="padding: 10px 0;" class="panel-body">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#correspondancecompte" data-toggle="tab"><?php echo $this->lang->line('correspondancecompte'); ?></a></li>
                    <li class=""><a href="#autogenecriture" data-toggle="tab"><?php echo $this->lang->line('autogenecriture'); ?></a></li>
                    <li class=""><a href="#autrepara" data-toggle="tab"><?php echo $this->lang->line('autreconfig'); ?></a></li>
                </ul>              
                <div class="tab-content mgbt-xs-20">
                    <div class="tab-pane active" id="correspondancecompte"> 
                        <div style="margin: 10px 0; " class="row">
                            <div class="form-group">
                                <label class="col-md-3 control-label"><?php echo $this->lang->line("option"); ?></label>
                                <div class="col-md-5 controls">
                                    <select name="option" id="parametrage_option" class="width-100" onchange="compta_parametrage_search(this)">
                                        <option <?php echo ($option == 'cg') ? 'selected' : ''; ?> value="cg"><?php echo $this->lang->line('comptegeneral'); ?></option>
                                        <option <?php echo ($option == 'methodepaie') ? 'selected' : ''; ?> value="methodepaie"><?php echo $this->lang->line('methodepaie'); ?></option>
                                        <option <?php echo ($option == 'bank') ? 'selected' : ''; ?> value="bank"><?php echo $this->lang->line('comptebank'); ?></option>
                                        <option <?php echo ($option == 'typedepense') ? 'selected' : ''; ?> value="typedepense"><?php echo $this->lang->line('typedepense'); ?></option>
                                        <option <?php echo ($option == 'typepaierecu') ? 'selected' : ''; ?>  value="typepaierecu"><?php echo $this->lang->line('typepairecu'); ?></option>
                                        <option <?php echo ($option == 'elementsalaire') ? 'selected' : ''; ?>  value="elementsalaire"><?php echo $this->lang->line('elementsalaire'); ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="ac" style="width: 100px;"><?php echo $this->lang->line('numordre'); ?></th>
                                        <th><?php echo $this->lang->line('libelle'); ?></th>
                                        <th><?php echo $this->lang->line('compte'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($dataset) {
                                        $i = 1;
                                        foreach ($dataset as $row) {
                                            ?>
                                            <tr>
                                                <td class="ac"><?php echo $i++ ?></td>
                                                <td><?php echo $row->libelle ?></td>
                                                <td>
                                                    <input type="hidden" name="idOption[]" value="<?php echo $row->idOption ?>" />
                                                    <select id="lst_compte" name="compte[]" placeholder="<?php echo $this->lang->line("compte"); ?>" class="cg width-100">
                                                        <option></option>
                                                        <?php $rscompte->getSelectOption("compte", $row->idCompte, array('classe', 'numero')); ?>
                                                    </select>  
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="panel-footer ar">
                            <button onclick="conf_save_compta_para_setting()" type="button" class="btn btn-primary "><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </div>
                    <div class="tab-pane" id="autogenecriture">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="ac" style="width: 100px;"><?php echo $this->lang->line('numordre'); ?></th>
                                        <th><?php echo $this->lang->line('libelle'); ?></th>
                                        <th><?php echo $this->lang->line('typeop'); ?></th>
                                        <th><?php echo $this->lang->line('auto'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($para_auto) {
                                        $i = 1;
                                        foreach ($para_auto as $row) {
                                            ?>
                                            <tr>
                                                <td class="ac"><?php echo $i++ ?></td>
                                                <td><?php echo $row->libelle ?></td>
                                                <td>
                                                    <select name="typeop[]" placeholder="<?php echo $this->lang->line("typeop"); ?>" class="validate[required] width-100">
                                                        <option></option>
                                                        <?php $rsTypeop->getSelectOption("libelle", $row->idTypeoperation); ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="hidden" name="idAuto[]" value="<?php echo $row->id ?>" />
                                                    <select name="isActivated[]" class="cg width-100">
                                                        <option <?php echo ($row->isActivated == 0) ? 'selected' : '' ?> value="0"><?php echo $this->lang->line("non"); ?></option>
                                                        <option <?php echo ($row->isActivated == 1) ? 'selected' : '' ?> value="1"><?php echo $this->lang->line("oui"); ?></option>
                                                    </select>  
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="panel-footer ar">
                            <button onclick="conf_save_compta_auto_gen()" type="button" class="btn btn-primary "><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </div>
                    <div class="tab-pane" id="autrepara">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="ac" style="width: 100px;"><?php echo $this->lang->line('numordre'); ?></th>
                                    <th><?php echo $this->lang->line('libelle'); ?></th>
                                    <th><?php echo $this->lang->line('option'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ac">1</td>
                                    <td><?php echo $this->lang->line('gencompteetud'); ?></td>
                                    <td>
                                        <select id="gencompteetud" class="cg width-100">
                                            <option <?php echo ($gencompteetud == 0) ? 'selected' : '' ?> value="0"><?php echo $this->lang->line("non"); ?></option>
                                            <option <?php echo ($gencompteetud == 1) ? 'selected' : '' ?> value="1"><?php echo $this->lang->line("oui"); ?></option>
                                        </select>  
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ac">2</td>
                                    <td><?php echo $this->lang->line('gencomptepers'); ?></td>
                                    <td>
                                        <select id="gencomptepers" class="cg width-100">
                                            <option <?php echo ($gencomptepers == 0) ? 'selected' : '' ?> value="0"><?php echo $this->lang->line("non"); ?></option>
                                            <option <?php echo ($gencomptepers == 1) ? 'selected' : '' ?> value="1"><?php echo $this->lang->line("oui"); ?></option>
                                        </select>  
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <br/>
                        <button onclick="conf_gencpteetudnocpte()" type="button" class="btn btn-primary "><i class="fa fa-magic"></i> <?php echo $this->lang->line('gencpteetudnocpte'); ?></button>
                        <br/>
                        <br/>
                        <button onclick="conf_gencptepersnocpte()" type="button" class="btn btn-primary "><i class="fa fa-magic"></i> <?php echo $this->lang->line('gencptepersnocpte'); ?></button>
                        <div class="panel-footer ar">
                            <button onclick="conf_save_autre_config()" type="button" class="btn btn-primary "><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#classe_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $('#frm_parametrage select').select2();
            $("#lst_compte").select2({minimumInputLength: 2});
        }
    });
    skipreadyfunction = true;
    
    function conf_gencpteetudnocpte() {
        confirmbox('gencpteetudnocpte()');
    }

    function gencpteetudnocpte() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>comptabilite/parametrage_auto_generate_compte_etudiant",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                }
            }
        });
    }
    
    
    function conf_gencptepersnocpte() {
        confirmbox('gencptepersnocpte()');
    }

    function gencptepersnocpte() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() ?>comptabilite/parametrage_auto_generate_compte_personnel",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                }
            }
        });
    }
    
    function conf_save_autre_config() {
        confirmbox('save_autre_config()');
    }

    function save_autre_config() {
        $.ajax({
            type: "POST",
            data: {
                gencompteetud: $('#gencompteetud').val(),
                gencomptepers: $('#gencomptepers').val()
            },
            url: "<?php echo base_url() ?>comptabilite/parametrage_autre_config_save",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                }
            }
        });
    }

    function conf_save_compta_ecriture_auto() {
        confirmbox('save_compta_ecriture_auto()');
    }

    function save_compta_ecriture_auto() {
        $.ajax({
            type: "POST",
            data: {
                compta_ecriture_auto: $('#parametrage_ecritureauto').val()
            },
            url: "<?php echo base_url() ?>comptabilite/parametrage_ecriture_auto_save",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                }
            }
        });
    }


    function conf_save_compta_auto_gen() {
        confirmbox("save_compta_auto_gen()");
    }

    function save_compta_auto_gen() {
        var myform = $("#frm_parametrage");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/parametrage_auto_gen_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

    function compta_parametrage_search() {
        var para = "reload=1&option=" + $('#parametrage_option').val();
        ajaxview("<?php echo base_url(); ?>comptabilite/parametrage", null, para);
    }

    function conf_save_compta_para_setting() {
        confirmbox("save_compta_para_setting()");
    }

    function save_compta_para_setting() {
        var myform = $("#frm_parametrage");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/parametrage_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

    function classe_edit(me) {
        var id = $(me).attr("data-id");
        var param = "id=" + id;
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/classe_edit", false, false, "me", param);
    }

    function classe_add_new() {
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/classe_new", false, false, "me");
    }

    function reload_parametrage_data() {
        $.ajax({
            type: "POST",
            data: {
                option: $('#parametrage_option').val()
            },
            url: "<?php echo base_url() ?>comptabilite/refresh_nationalite_list",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#nationalite').empty();
                    $('#nationalite').append(opt);
                }
            }
        });
    }


</script>

