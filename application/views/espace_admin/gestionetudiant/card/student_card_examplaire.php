<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card')"><?php echo $this->lang->line('carteetudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('examplaire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('examplaire'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-puzzle-piece"></i> </span><?php echo $this->lang->line('lstexamplaire'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_examplaire')" > <i class="fa fa-refresh"></i>  </div>       
                <div data-title="<?php echo $this->lang->line('rpt_liste_etud_to_cancel'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div  class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_model_examplaire')" class="btn btn-sm btn-info"> <i class="fa fa-list"></i>  <?php echo $this->lang->line('modelsexmplaire'); ?></button>
                <button onclick="student_card_examplaire_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i>  <?php echo $this->lang->line('newexmplaire'); ?></button>
            </div>
            <table id="list_etudiant" class="table table-hover" >
                <thead>
                    <tr>
                        <th><?php echo $this->lang->line('model'); ?></th>
                        <th><?php echo $this->lang->line('recto'); ?></th>
                        <th><?php echo $this->lang->line('verso'); ?></th>
                        <th class="ac">
                            <?php echo $this->lang->line("used"); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        if($examplaire){
                            foreach ($examplaire as $row) {
                    ?>
                    <tr class="<?php echo  ($row->isSelected) ? 'success':'' ?>">
                        <td><img alt="." class="thumbnail" src="<?php echo base_url().'dbfiles/card/template/'.$row->model ?>" /></td>
                        <td><img alt="." class="thumbnail" src="<?php echo base_url().'dbfiles/card/examplaire/'.$row->recto ?>" /></td>
                        <td><img alt="." class="thumbnail" src="<?php echo base_url().'dbfiles/card/examplaire/'.$row->verso ?>" /></td>
                        <td style="vertical-align:middle;" class="ac">
                            <div class="vd_radio radio-success">
                                <input onchange="conf_update_selected_model(<?php echo $row->id ?>)" name="exple" id="exemplaire_<?php echo $row->id ?>" value="option3" <?php echo  ($row->isSelected) ? 'checked':'' ?> type="radio">
                            <label for="exemplaire_<?php echo $row->id ?>"></label>
                          </div>
                        </td>
                    </tr>
                    <?php 
                            }
                        } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
        <button onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_model_examplaire')" class="btn btn-sm btn-info"> <i class="fa fa-list"></i>  <?php echo $this->lang->line('modelsexmplaire'); ?></button>
        <button onclick="student_card_examplaire_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i>  <?php echo $this->lang->line('newexmplaire'); ?></button>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#list_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100]
            });
            $("#rpt_liste_etud_filiere, #rpt_liste_etud_niveau, #para_anneescholaire, #displaymode").select2();
            clear_menu_errors();
        }
    });

    skipreadyfunction = true;
    
    function student_card_examplaire_new(){
        ajaxpopupform("<?php echo base_url(); ?>gestionetudiant/student_card_examplaire_new", false, false, "me");
    }
    
    function conf_update_selected_model(id){
        confirmbox('update_selected_model('+ id + ')');
    }
    
    function update_selected_model(id){
        $.ajax({
            type: "POST",
            data: {
                id: id
            },
            url: "<?php echo base_url() . "gestionetudiant/student_card_examplaire_selected"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_examplaire');
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }
    
</script>

