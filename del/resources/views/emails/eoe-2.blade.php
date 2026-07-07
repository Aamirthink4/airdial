<!DOCTYPE html>
<html lang="en">
    <body>
        <a href="https://emperorofeducation.com" target="_blank">
            <img style="width:100%" src="https://emperorofeducation.com/assets/img/eoe-full-page.png" />
        </a>
    </body>
</html>


<div id="more" style="display: none;">
<!-- Add the remaining content here -->
</div>
  
<a href="javascript:void()" id="readMoreBtn" class="btn btn-primary" onclick="toggleReadMore()" >Read More</a>

<script>
    function toggleReadMore() {
    var moreText = document.getElementById("more");
    var btnText = document.getElementById("readMoreBtn");

    if (moreText.style.display !== "none") {
        moreText.style.display = "inline";
        btnText.innerHTML = "Read Less";
    } else {
        moreText.style.display = "none";
        btnText.innerHTML = "Read More";
    }
    }
</script>