<?php
$bikes = $args['bikes'];
$pos = $args['pos'];
if (empty($bikes[$pos])) {
    return;
}
$moto = $bikes[$pos];
?>
<div class="bike-item" pos="<?=$pos?>">
    <a href="<?=$moto['link']?>">
		<img class="thumbnail" src="<?=$moto['thumbnail']?>" alt="bike">
	</a>
    <span class="name"><?= $moto['name'] ?></span>
    <div class="close-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M12.25 12.25L7.00002 7.00002M7.00002 7.00002L1.75 1.75M7.00002 7.00002L12.25 1.75M7.00002 7.00002L1.75 12.25" stroke="#F1F1F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <div class="edit-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M2.33203 11.6671H11.6654M2.33203 11.6671V9.33373L6.9987 4.66706M2.33203 11.6671L4.66536 11.667L9.33203 7.00039M6.9987 4.66706L8.67206 2.99368L8.67307 2.99269C8.90342 2.76234 9.0188 2.64696 9.1518 2.60375C9.26896 2.56568 9.39517 2.56568 9.51233 2.60375C9.64524 2.64693 9.76048 2.76218 9.9905 2.9922L11.0054 4.00708C11.2364 4.23809 11.352 4.35365 11.3952 4.48684C11.4333 4.604 11.4333 4.7302 11.3952 4.84736C11.352 4.98045 11.2366 5.09584 11.0059 5.32652L11.0054 5.32701L9.33203 7.00039M6.9987 4.66706L9.33203 7.00039" stroke="#262626" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>

    <div class="add_item_box">
        <div class="add_icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M6 12H12M12 12H18M12 12V18M12 12V6" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <span>OPTION 1</span>
    </div>
</div>