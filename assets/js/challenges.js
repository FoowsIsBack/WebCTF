const categoryButtons = document.querySelectorAll('.cat_listing');
const challengeCards = document.querySelectorAll('.challenges_card1, .challenges_card2, .challenges_card3');
const searchInput = document.getElementById('search');

let selectedCategory = 'all';

function filterChallenges(){
    const searchValue = searchInput.value.toLowerCase().trim();

    challengeCards.forEach(card => {
        const category = card.dataset.category;
        const content = card.textContent.toLowerCase();

        const categoryMatch =
            selectedCategory === 'all' ||
            category === selectedCategory;

        const searchMatch =
            content.includes(searchValue);

        if(categoryMatch && searchMatch){
            card.style.display = 'block';
        }else{
            card.style.display = 'none';
        }
    });
}

categoryButtons.forEach(button => {
    button.addEventListener('click', function(){
        categoryButtons.forEach(btn => {
            btn.classList.remove('active');
        });

        this.classList.add('active');

        selectedCategory = this.dataset.category;

        filterChallenges();
    });
});

searchInput.addEventListener('input', filterChallenges);