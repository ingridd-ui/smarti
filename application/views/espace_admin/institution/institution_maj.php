<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>institution/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('administration'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('institution'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <!-- Table -->
    <div class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('institution'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>institution/maj_institution')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>institution/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('institution'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>institution/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <table class="table table-hover" id="institution_rec_datatable">
            <thead>
                <tr>
                    <th class="ac" style="max-width:30px;">#</th>
                    <th><?php echo $this->lang->line('nom'); ?></th>
                    <th>
                        <?php echo $this->lang->line('numregistration'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('tel'); ?>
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
                            <td class="ac"><?php echo ++$n; ?></td>
                            <td>
                                <?php echo $row->nom?>
                            </td>
                            <td>
                                <?php echo $row->numReg; ?>
                            </td>
                            <td>
                                <?php echo $row->tel; ?>
                            </td>
                            <td class="ac">
                                <button disabled class='btn btn-xs btn-primary' 
                                        data-target ="<?php echo $row->id; ?>"
                                        title="<?php echo $this->lang->line('edit'); ?>" 
                                        id="edit_ins_-<?php echo $row->id; ?>"
                                        onclick='edit_record(this)'> 
                                    <i class='fa fa-pencil'></i> 
                                </button> 
                                <button disabled class='btn btn-xs btn-danger' 
                                        data-target ="<?php echo $row->id; ?>"
                                        title="<?php echo $this->lang->line('edit'); ?>" 
                                        id="delete_ins_-<?php echo $row->id; ?>"
                                        onclick='del_record(this)'> 
                                    <i class='fa fa-trash-o'></i> 
                                </button>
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
        <button id="btn_para_new_record_01" onclick="addnew_record()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new'); ?></button>
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
            jQuery(document).ready(function ($) {
                
                if (!skipreadyfunction) {
                    var oTable = $("#institution_rec_datatable").dataTable({
                        "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ;
                ?>.js"},
                        "iDisplayLength": 10,
                        "aLengthMenu": [10, 25, 50, 100],
                        "sPaginationType": "full_numbers", "aoColumns":
                                [
                                    null,
                                    null,
                                    null,
                                    null,
                                    {"bSortable": false}
                                ]
                    });

                }
            });
            skipreadyfunction = true;


            function edit_record(me) {
                var param = "target_code=" + $(me).attr("data-code");
                $("#institution_rec_datatable").attr("currentEdit", $(me).attr("id"));
                ajaxpopupform("<?php echo base_url(); ?>institution/edit_institution", false, false, "lg", param);

            }

            function addnew_record() {
                ajaxpopupform("<?php echo base_url(); ?>institution/new_institution", false, false, "lg");
            }

</script>

