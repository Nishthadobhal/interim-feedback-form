const sliders=document.querySelectorAll('.satisfaction-slider');
const  rangevalues=document.querySelectorAll('.range-value');

const updateslider=(slider,rangevalue)=>{
    const value=parseInt(slider.value,10);
    const max=parseInt(slider.max,10);

    let thumbimage="start.gif";
    let text='';
    let backgroundColor="#d9d9d9";
    let textColor = '#080808';
    if(value===0){
        thumbimage="start.gif";
        text='Slide to choose';
    }else if(value<=5){
        thumbimage="poor.gif";
        text='poor';
         backgroundColor = '#E50914';
        textColor = '#ffffff';
    }else if(value<=10){
         thumbimage = 'need-improvement.gif';
        text = 'Needs Improvement';
        backgroundColor = '#FF6400';
        textColor = '#ffffff';
    }else if(value<=15){
       thumbimage = 'poor.gif';
        text = 'Satisfactory';
        backgroundColor = '#FFCC00';
        textColor = '#ffffff';
    }else if (value <= 20) {
        thumbimage = 'start.gif';
        text = 'Very Good';
        backgroundColor = '#92BB18';
        textColor = '#ffffff';
} else if (value <= 25) {
        thumbimage = 'start.gif';
        text = 'Excellent';
        backgroundColor = '#00A538';
        textColor = '#ffffff';
    }


    // Update the thumb image by setting the thumb image for the specific slider
 slider.style.setProperty('--thumb-image', `url('${thumbimage}')`);
rangevalue.textContent = text;
    rangevalue.style.backgroundColor = backgroundColor;
    rangevalue.style.color = textColor;

    // Determine color based on value
    let color = '#d9d9d9';
    if (value >= 0 && value < 5) {
        color = '#E50914';
    } else if (value >= 5 && value < 10) {
        color = '#FF6400';
    } else if (value >= 10 && value < 15) {
        color = '#FFCC00';
    } else if (value >= 15 && value < 20) {
        color = '#92BB18';
    } else if (value >= 20 && value <= 25) {
        color = '#00A538';
    }

 const gradient = generateGradient(value, color);
    slider.style.background = gradient;
};

const generateGradient = (value, color) => {
    let gradient = `linear-gradient(to right,`;
    if (value < 5) {
        gradient += ` ${color} ${value * 20}%, #d9d9d9 ${value * 20}%`;
    } else if (value < 10) {
        gradient += ` #E50914 0%, #E50914 20%, ${color} ${(value - 5) * 20 + 20}%, #d9d9d9 ${(value - 5) * 20 + 20}%`;
    } else if (value < 15) {
        gradient += ` #E50914 0%, #E50914 20%, #FF6400 20%, #FF6400 40%, ${color} ${(value - 10) * 20 + 40}%, #d9d9d9 ${(value - 10) * 20 + 40}%`;
    } else if (value < 20) {
        gradient += ` #E50914 0%, #E50914 20%, #FF6400 20%, #FF6400 40%, #FFCC00 40%, #FFCC00 60%, ${color} ${(value - 15) * 20 + 60}%, #d9d9d9 ${(value - 15) * 20 + 60}%`;
    } else if (value < 25) {
        gradient += ` #E50914 0%, #E50914 20%, #FF6400 20%, #FF6400 40%, #FFCC00 40%, #FFCC00 60%, #92BB18 60%, #92BB18 80%, ${color} ${(value - 20) * 20 + 80}%, #d9d9d9 ${(value - 20) * 20 + 80}%`;
    } else if (value === 25) {
        gradient += ` #E50914 0%, #E50914 20%, #FF6400 20%, #FF6400 40%, #FFCC00 40%, #FFCC00 60%, #92BB18 60%, #92BB18 80%, ${color} 80%`;
    }
    gradient += `)`;
    return gradient;
};





// Initialize sliders with value 25
sliders.forEach((slider, index) => {
    slider.value = 25;
    updateslider(slider, rangevalues[index]); // Initialize the slider's value and thumb image
    slider.addEventListener('input', () => updateslider(slider, rangevalues[index]));
});
// Set sliders to 0 step by step after a delay
setTimeout(() => {
    let currentValue = 25;
    const decrementInterval = setInterval(() => {
        if (currentValue <= 0) {
            clearInterval(decrementInterval);
        } else {
            currentValue--;
            sliders.forEach((slider, index) => {
                slider.value = currentValue;
                updateslider(slider, rangevalues[index]);
            });
        }
    }, 50); // Adjust the interval delay as needed (100 ms = 0.1 seconds per step)
}, 1000); // Adjust the initial delay as needed (3000 ms = 3 seconds)

