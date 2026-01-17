
    <!--Nav Outer-->
    <div class="nav-outer clearfix">         
        <nav class="main-menu">
            <ul class="navigation clearfix">
                <?php 
                    $menu_items = wp_get_menu_array('main-menu');
                    $link = get_permalink(get_the_ID());

                    foreach($menu_items as $key => $menu_item){
                        if($link == $menu_item['url']){
                            $class = 'current';
                        }else{
                            $class = '';
                        }
                        if($menu_item['children']){
                ?>
                            <li class="dropdown <?=$class?>">
                                <a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a>
                                <ul>
                                    <?php 
                                        foreach($menu_item['children'] as $child_key => $child_item){
                                            if($link == $child_item['url']){
                                                $c_class = 'current';
                                            }else{
                                                $c_class = '';
                                            }
                                    ?>
                                            <li class="<?=$c_class?>">
                                                <a href="<?=$child_item['url']?>"><?=$child_item['title']?></a>
                                            </li>
                                    <?php 
                                        }
                                    ?>
                                </ul>
                            </li>
                <?php 
                        }else{
                ?>
                            <li class="<?=$class?>">
                                <a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a>
                            </li>
                <?php
                        }
                    }
                ?>
            </ul>
        </nav>
        <!-- Main Menu End-->
    </div>