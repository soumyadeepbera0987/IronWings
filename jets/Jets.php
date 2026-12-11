<?php

require_once __DIR__ . '/../db.php';
$stmt = $conn->query("SELECT * FROM aircraft");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>




<?php include __DIR__ . '/../header.php';?>

<!--  pixelsquid.com-->

<?php 
    // $items = [
    //     ["name" => "Chengdu J-20 'Fagin'" , "image" => "/jnr/jets/pics/Daco_225556.png" ,"cmpny"=>"Chengdu Aircrafts Corp. ", "type"=>"Air-Superiority"],
    //     ["name" => " Su-27 'Flanker'" , "image" => "/jnr/jets/pics/flanker.png","cmpny"=>"JSC Sukhoi Co. ", "type"=>"Air-Superiority"],
    //     ["name" => " Su-25 'Frogfoot'" , "image" => "/jnr/jets/pics/su25.png","cmpny"=>"JSC Sukhoi Co. ", "type"=>"Air-Superiority"],
    //     ["name" => " F-35 'Lightning-II'" , "image" => "/jnr/jets/pics/f35.png","cmpny"=>"Lockheed Martin", "type"=>"Multirole"],
    //     ["name" => " F/A-18 'Hornet'" , "image" => "/jnr/jets/pics/f18.png","cmpny"=>"McDonnell Douglas ", "type"=>"Multirole"],
    //     ["name" => " JAS Gripen " , "image" => "/jnr/jets/pics/gripen.png","cmpny"=>"Saab AB", "type"=>"Multirole-Fighter"],

    // ];

    // $background = "/jnr/bg2.png";

?>


    <div class="search-section">
        <i class="fas fa-magnifying-glass search-icon"></i>
        <input type="text" placeholder="Search for jets, engines, exhausts..." class="search-bar">
    </div>

    <main class="jet-grid">


    <?php foreach($items as $item): ?>

        <div class="jet-item">
            <a class="item-image" href="#">
                <!-- <img src="<?php echo $background?>" class="bg" alt=""> -->
                <img src="<?php echo $item['image'] ?>" class="item" alt="Fagin">
            </a>
            <div class="jet-info">
                <h3><?php echo htmlspecialchars($item['name']) ?></h3>
                <a class="sukhoi" ><?php echo htmlspecialchars($item['company']) ?></a>
                <span class="genre-tag"><?php echo htmlspecialchars($item['type'])?></span>
            </div>
        </div>

    <?php endforeach; ?>

        <!-- <div class="jet-item">
            <a class="item-image" href="#">
                <img src="/jnr/bg3.png" class="bg" alt="">
                <img src="/jnr/jets/pics/flanker.png" class="item" alt="Daco">
            </a>
            <div class="jet-info">
                <h3>Su-27 'Flanker'</h3>
                <a class="sukhoi" >JSC Sukhoi Co.</a>
                <span class="genre-tag">Air-Superiority</span>
            </div>
        </div> -->
        


        
    </main>

    <glass-element href="#" class="btn-more"
        style="z-index:1; --glass-padding: 32px;"
        onclick="console.log('hello world')"
        height="50"
        strength="40"
        radius="32"
        depth="5"
        background-color="rgba(0, 0, 0, 0.12)"
        chromatic-aberration="3">

    More coming bro

    </glass-element>

<?php include __DIR__.'/../footer.php'; ?>