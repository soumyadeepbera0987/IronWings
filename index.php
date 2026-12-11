<?php include 'header.php'; ?>


<div class="overlay" id="overlay"></div>
<main>
    <div class="hero"> 
        <h1>Welcome to Iron-Wings!</h1>
        <p>Choose what you are crazy about</p>
        <div class="chs-container">


            <a href="jets/Jets.php" class="chs">Jets</a>
            
            <a href="#" class="chs">Propeller</a>
            
            <a href="/jnr/heli/heli.php" class="chs">Helicopters</a>
            
        </div> 

        <glass-element href="#" class="btn"
        style="z-index:1; --glass-padding: 32px;"
        onclick="console.log('hello world')"
        height="50"
        strength="40"
        radius="32"
        depth="5"
        background-color="rgba(0, 0, 0, 0.12)"
        chromatic-aberration="3"> See more </glass-element>


        <!-- <glass-element
    onclick="console.log('hello world')"
    style="z-index:10; --glass-padding: 32px;"
    width="100"
    height="48"
    radius="32"
    depth="5"
    blur="1"
    strength="40"
    background-color="rgba(255, 255, 255, 0.12)"
    chromatic-aberration="2">
</glass-element> -->
    </div>
</main>




<?php include 'footer.php'; ?>