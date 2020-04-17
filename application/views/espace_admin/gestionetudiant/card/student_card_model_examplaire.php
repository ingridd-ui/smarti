<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card')"><?php echo $this->lang->line('carteetudiant'); ?></a> </li>
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_examplaire')"><?php echo $this->lang->line('examplaire'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('model'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('modelsexmplaire'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-puzzle-piece"></i> </span><?php echo $this->lang->line('lstmodel'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_model_examplaire')" > <i class="fa fa-refresh"></i>  </div>       
                <div data-title="<?php echo $this->lang->line('rpt_liste_etud_to_cancel'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div  class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button disabled class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i>  <?php echo $this->lang->line('newmodel'); ?></button>
            </div>
            <table id="list_etudiant" class="table table-hover" >
                <thead>
                    <tr>
                        <th><?php echo $this->lang->line('libelle'); ?></th>
                        <th><?php echo $this->lang->line('apercu'); ?></th>
                        <th class="ac">
                            <?php echo $this->lang->line("model"); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($rsmodel){
                            foreach ($rsmodel as $row) {
                    ?>
                    <tr>
                        <td style="vertical-align: middle;"><?php echo $row->libelle ?></td>
                        <td><img class="thumbnail" src="<?php echo base_url().'dbfiles/card/template/'.$row->bg_img_exple ?>" /></td>
                        <td class="ac" style="vertical-align: middle;">
                            <a target="_blank" href="<?php echo base_url().'dbfiles/card/template/'.$row->bg_img_tpl ?>" class='btn btn-xs btn-primary'> <i class='fa fa-download'></i> <?php echo $this->lang->line("telecharger"); ?></a>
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
    
</script>

