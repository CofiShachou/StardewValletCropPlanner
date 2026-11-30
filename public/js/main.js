let season=1;

//todo    ///////////////////////   GENERISANJE KALENDARA    ///////////////////////////////
for(let i=-6;i<29;i++){
    let days=["M","T","W","Th","F","Sa","Su"];
    // let text=`<div class='day `;

    // if(i>-7 && i<1) text+=`dayName row1 `;
    // if(i%7 == 0) text+="col7 ";
    // if((i-1)%7 == 0 ) text+="col1 ";
    // if(i>21 && i<29) text+="row4 ";

    // if(i>0)text+=`'><p>${i}</p></div>`;
    // else text+=`'><p>${days[i+6]}</p>`;
    // $("#planner").append(text);
}
//todo    ///////////////////////////////////////////////////////


//todo  //////////////////  KLIK NA DAN   /////////////////////////////
$(".day").click(function(){
    console.log($("p",this).text());
    $fertilizers=[];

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
            console.log("Uspeo");
            
        },
        error:function(err){
            console.log("Greska");
            
        }

    })
    $.ajax({
        url:"/getCrops",
        method:"GET",
        success:function(data){
            // console.log(data);
            $crops=data;
            console.log($crops);
            
            for($crop of $crops){
                // console.log($crop["name"]);
                if($crop["season_id"]==season)
                $("#crops").append(`<option value="${$crop["id"]}"><img src="images/${$crop["image"]}" class="cropImage"/>${$crop["name"]}</option>`)
            }
            console.log("Uspeo");
            
        },
        error:function(err){
            console.log("Greska");
            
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