<div id="formule_de_calcul" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bookmark-o"></i> 
            </span><?php echo $this->lang->line('moyenneperiodik'); ?> </h3>
        <div class="vd_panel-menu">
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">

        <div style="margin:0;" class="row">
            <div class="col-md-8">
                <div style="margin-bottom:0;" class="panel widget light-widgett">
                    <div style="padding:5px 15px;" class="panel-body">
                        <table id="list_des_evaluation" class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="ac">#</th>
                                    <th><?php echo $this->lang->line('description'); ?></th>
                                    <th><?php echo $this->lang->line('coefficient'); ?></th>
                                    <th class="ac"><?php echo $this->lang->line('variable'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($rsdispline) {
                                    $i = 1;
                                    foreach ($rsdispline as $row) {
                                        ?>
                                        <tr>
                                            <td class="ac"><?php echo $i; ?></td>
                                            <td><?php echo $row->code .' - '.$row->description; ?></td>
                                            <td><?php echo $row->coefficient; ?></td>
                                            <td class="ac"><?php echo "k" . $i++; ?></td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                    <div style="padding:5px 15px;" class="panel-body">
                        <div class="alert alert-info aj">
                            <strong><h4><?php echo $this->lang->line('note'); ?>:</h4></strong>
                            <?php echo $this->lang->line('formuule_note_periodik'); ?>
                        </div>
                        <div class="alert alert-success">
                            <strong><h4><?php echo $this->lang->line('formule'); ?>:</h4></strong>
                            m(x) = <div style="display: inline-block; vertical-align: middle; margin: 0 0.2em 0.4ex">
                                <div> <span style="display: block; padding-top: 0.15em; text-align: center;">&nbsp;k1 + k2 ... + kn&nbsp;</span>  
                                    <span style="display: block; padding-top: 0.15em; border-top: thin solid black; text-align: center;">n</span> </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        var roleTable_ev = $("#list_des_evaluation").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 20]
        });
    });
    
</script>
