<?php include 'header.php'; ?>

<main> 
    <div class="yes">
        <div class="box1">
            <h1>New to Iron-Wings ?</h1>
            <a href="#">Sign-up Now</a>


        </div>

        <div class="box2">

            <h3>Log in to your account</h3>
            <form action="submit_url">
                <label for="name">Name</label>
                <input type="text" placeholder="Enter Name" required>
                <label for="email">Email</label>
                <input type="email" placeholder="e.g. - Abc@hotmail.com" required>
                <label for="Password">Password</label>
                <input type="password" name="password" id="pwd" placeholder="password must be 8 digits long" minlength="8" required>
                <button type="submit">Submit</button>
                <button type="reset">Reset</button>
            </form>
        </div>
    </div>
</main>

<?php include 'footer.php';?>