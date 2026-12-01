//todo  ///  TODO /////
//todo 
//todo -Dodaj slike za seed packet
//todo -Ispisuj slike seed umesto crop
//todo - Izracunaj havest time za planted crops
//todo 
//todo /////////////////////////////


$.ajaxSetup({
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
});
let season=1;



//todo  //////////////////  KLIK NA DAN   /////////////////////////////
$(".day").click(function(){
    // console.log($("p",this).text());
    $fertilizers=[];
    $.ajax({
        url:"/getCropsForDay",
        method:"POST",        
        data:{day:$("p",this).text()},
        success:function(data){
            // console.log(data);
            $cropsForDay=data["cropsForDay"];
            for($crop of $cropsForDay){
                    $text=`<div class="plantedRow">
                    <img src="images/${$crop.get_crop.image}" alt="${$crop.get_crop.image}" class='miniPlantedCrop' />
                    <p>${$crop.get_crop.name}</p>

                    <p>${$crop.ammount}</p>

                    <img src="images/${$crop.get_fertilizer.image}" alt="${$crop.get_fertilizer.image}" class='miniPlantedCrop' />
                    <p>${$crop.get_fertilizer.name}</p>
                    
                    </div>
                    `;
                    $("#plantsOnDay").append($text);
            }
        },
        error:function(err){
            console.log("Greska pri dohvatanju crops za dan");
        }
    })
    // $plants=$(".plantedCrops",this).html();
    // $("#plantsOnDay").html($plants);

    $.ajax({
        url:"/getFertilizers",
        method:"GET",
        success:function(data){
            // console.log(data);
            $fertilizers=data;
            for($f of $fertilizers){
                $("#fertilizer").append(`<option value="${$f["id"]}"><img src="images/${$f["image"]}" class="fertilizerImage"/>${$f["name"]}</option>`)
            }

            $("#plantWrap").css("display","flex");
            setTimeout(() => {
                $("#plantHero").css("transform","translateY(50px)");
            }, 1);
            // console.log("Uspeo");
            
        },
        error:function(err){
            console.log("Greska pri dohvatanju fertilizers");
            
        }

    })
    $.ajax({
        url:"/getCrops",
        method:"GET",
        success:function(data){
            // console.log(data);
            $crops=data;
            // console.log($crops);
            
            for($crop of $crops){
                // console.log($crop["name"]);
                if($crop["season_id"]==season)
                $("#crops").append(`<option value="${$crop["id"]}"><img src="images/${$crop["image"]}" class="cropImage"/>${$crop["name"]}</option>`)
            }
            // console.log("Uspeo");
            
        },
        error:function(err){
            console.log("Greska pri dohvatanju crops");
            
        }

    })

    
})
//todo    ///////////////////////////////////////////////////////

//todo    //////////////////////////   SUBMIT PLANT FORME   /////////////////////////////

$("#plantForm").on("submit",function(e){
    e.preventDefault();
    $.ajax({
        url:"/plantCrop",
        method:"POST",
        data:$(this).serialize(),
        success:function(data){
            console.log("Poslao");
            rePlant();
        },
        error:function(err){
            console.log("Greska pri plant");
            
        }
    })

    
})


//todo    ///////////////////////////////////////////////////////
//todo    /////////////////////    REPLANT    //////////////////////////////////
function rePlant(){
    let $data=[];
    $.ajax({
        url:"/getRePlantCrops",
        method:"GET",
        success:function(dataCrops){
            console.log("Primio");
            console.log(dataCrops["cropsData"]);
            $data=dataCrops["cropsData"];

            $("#planner").html("");
            for(let i=-6;i<29;i++){
            let days=["M","T","W","Th","F","Sa","Su"];
            let text=`<div class='day `;

            if(i>-7 && i<1) text+=`dayName row1 `;
            if(i%7 == 0) text+="col7 ";
            if((i-1)%7 == 0 ) text+="col1 ";
            if(i>21 && i<29) text+="row4 ";
            if(i>0){
                text+=`'><p>${i}</p><div class="plantedCrops">`
                for(let $crop of $data){
                    if($crop.day==i)
                    text+=`<img src="images/${$crop.get_crop.image}" alt="{{ ${$crop.get_crop.image} " class='miniPlantedCrop' "/>`;
                    // console.log($crop.get_crop.name);
                }
                text+=`</div></div>`;
            }
            else text+=`'><p>${days[i+6]}</p>`;
            $("#planner").append(text);
        }
        }
    })
    
}
//todo    ///////////////////////////////////////////////////////

//todo    /////////////////////    PROMENA SEZONE    //////////////////////////////////
$("#seasons>div").click(function(){
    let seasonName=$("p",this).text().toLowerCase();
    
    $("#planner").css("background-image",`url("/images/${seasonName}.jpg")`);
    season=$("p",this).attr("data-value");
    console.log(season);
})
//todo    ///////////////////////////////////////////////////////