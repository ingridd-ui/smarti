<div id="sout_new_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('pgmesoute'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_soutenance_mf" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#sout_new_general_info"><?php echo $this->lang->line('generalite'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#elementsalaire"><?php echo $this->lang->line('formulecalculnotedeclasse'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="sout_new_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->filiere ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->niveau ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('etudiant'); ?> </label>
                            <div class="col-md-8 controls">
                                <input type="hidden" name="id" value="<?php echo $soutenance->id ?>"/>
                                <input disabled value="<?php echo $soutenance->matricule . ' | ' . $soutenance->nompren ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->tel ?>" type="text" />
                            </div>
                        </div>
                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:">
                                <div id="sout_new_imgpreviewcontenair" data-imgFolder = "" style="width: 175px; height: 175px; margin: 0; overflow: hidden;" class="thumbnail">
                                    <img  id="sout_new_img" style="width:170px; height: 170px;" alt="Image !!!" src="<?php if ($soutenance->picture != "") echo base_url() . "dbfiles/etudiant_profile/" . $soutenance->picture; ?>" />
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div style="margin-bottom:0px;" class="panel widget light-widget panel-bd-top">
                            <div style="padding: 20px 0px 0px;" class="panel-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"><?php echo $this->lang->line('noteclasse'); ?></label>
                                            <div class="col-md-8 controls">
                                                <div class="input-group">
                                                    <input onkeyup="calculate_mf()" name="note_classe" id="note_classe" value="" style="width: 70%;"  type="text">
                                                    <input onkeyup="calculate_mf()" id="pourcentage_note_classe" value="<?php echo $pourcentage_note_classe ?>" style="width: 28%;" type="text">
                                                    <span class="input-group-addon">%</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"><?php echo $this->lang->line('notesoutenance'); ?></label>
                                            <div class="col-md-8 controls">
                                                <div class="input-group">
                                                    <input disabled id="noteSoutenance" value="<?php echo round($soutenance->noteSoutenance,2); ?>" style="width: 70%;"  type="text">
                                                    <input onkeyup="calculate_mf()" id="pourcentage_soutenance" value="<?php echo $pourcentage_soutenance ?>" style="width: 28%;" type="text">
                                                    <span class="input-group-addon">%</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"><?php echo $this->lang->line('notefincycle'); ?></label>
                                            <div class="col-md-8 controls">
                                                <input readonly id="notefincycle_" name="notefincycle" value="" type="text" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <textarea id="soutenance_observation" name="observation_general" rows="5" class="width-100" placeholder="<?php echo $this->lang->line('observation'); ?>"><?php echo $soutenance->observation ?></textarea>
                                    </div>
                                </div>     
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="elementsalaire" class="tab-pane">
                <div id="formule_de_calcul" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
                    <div style="padding: 0; box-shadow: 0; " class="panel-body">
                        <div style="margin:0;" class="row">
                            <div class="col-md-8">
                                <div style="margin-bottom:0;" class="panel widget light-widgett">
                                    <div style="padding:5px 15px;" class="panel-body">
                                        <table id="list_des_evaluation" class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('periode'); ?></th>
                                                    <th class="ac"><?php echo $this->lang->line('moyenne'); ?></th>
                                                    <th class="ac"><?php echo $this->lang->line('variable'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                        $i =1;
                                                        $mx=0;
                                                    if($lst_moyenne){
                                                        foreach ($lst_moyenne as $row) {
                                                            $mx += $row->moy_finale;
                                                ?>
                                                <tr>
                                                    <td><?php echo $row->periode ?></td>
                                                    <td class="ac"><?php echo $row->moy_finale ?></td>
                                                    <td class="ac"><?php echo 'y'.$i++ ?></td>
                                                </tr>
                                                <?php
                                                        }
                                                        $mx = $mx/($i-1);
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        m(x) = <?php echo $mx  ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                                    <div style="padding:5px 15px;" class="panel-body">
                                        <div class="alert alert-info aj">
                                            <strong><h4><?php echo $this->lang->line('note'); ?>:</h4></strong>
                                            <?php echo $this->lang->line('formule_moy_de_classe'); ?>
                                        </div>
                                        <div class="alert alert-success">
                                            <strong><h4><?php echo $this->lang->line('formule'); ?>:</h4></strong>
                                            m(x) = <div style="display: inline-block; vertical-align: middle; margin: 0 0.2em 0.4ex">
                                                <div> <span style="display: block; padding-top: 0.15em; text-align: center;">&nbsp;y1 + y2 ... + yn&nbsp;</span>  
                                                    <span style="display: block; padding-top: 0.15em; border-top: thin solid black; text-align: center;">n</span> </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    #sout_new_form_salaire .tab-pane{
        min-height: 300px !important;
    }
</style>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
       $('#note_classe').val(<?php echo round($mx,2) ?>);
        var oTable = $("#list_des_evaluation").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 25, 50, 100],
            "sPaginationType": "full_numbers"
        });
        calculate_mf();
    });

    function conf_mf_save() {
        if ($('#frm_soutenance_mf').validationEngine("validate")) {
            confirmbox('soutenance_mf_save()');
        }
    }

    function soutenance_mf_save() {
        var myform = $("#frm_soutenance_mf");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/soutenance_moyenne_fin_cycle_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    closepopupform();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
            unwait();
        }
    }
    
    function calculate_mf(){
        mf = (($('#note_classe').val()*$('#pourcentage_note_classe').val())/100 + ($('#noteSoutenance').val()*$('#pourcentage_soutenance').val())/100);
        $('#notefincycle_').val(mf);
    }
</script>