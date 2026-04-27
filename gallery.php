<?php include 'includes/header.php'; ?>

<main>
    <section class="section-title" style="padding-top: 100px;">
        <div class="container">
            <h2>Gallery & Stories</h2>
            <div class="underline"></div>
            <p style="margin-top: 20px;">Immerse yourself in breathtaking glimpses of nature and witness the transformative steps we're taking to protect our precious planet.</p>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="grid">
                <!-- Gallery Item 1 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature1/800/600" data-title="The Amazon Rainforest" data-description="Embark on a journey through the lush Amazon Rainforest, the vital lungs of our planet, teeming with unparalleled biodiversity and oxygen-rich wonders.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature1/800/600" alt="Nature">
                        <div class="overlay">
                            <h4>The Amazon Rainforest</h4>
                            <p>Protecting the lungs of our planet is vital for global oxygen and biodiversity.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 2 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature2/800/600" data-title="Renewable Future" data-description="Discover the radiant power of solar energy, illuminating a sustainable path forward and energizing communities with clean, renewable vitality.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature2/800/600" alt="Solar Energy">
                        <div class="overlay">
                            <h4>Renewable Future</h4>
                            <p>Harnessing the power of the sun to provide clean energy for all communities.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 3 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature3/800/600" data-title="Clean Oceans" data-description="Dive into the pristine depths of our revitalized oceans, where plastic-free waters nurture marine life and sustain the delicate balance of our global food chain.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature3/800/600" alt="Ocean Cleanup">
                        <div class="overlay">
                            <h4>Clean Oceans</h4>
                            <p>Removing plastic waste from our oceans to save marine life and our food chain.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 4 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature4/800/600" data-title="Urban Gardening" data-description="Transform urban landscapes into verdant havens, cultivating sustainable farming practices that reconnect cities with the nurturing embrace of nature.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature4/800/600" alt="Urban Gardening">
                        <div class="overlay">
                            <h4>Urban Gardening</h4>
                            <p>Bringing nature back to cities through sustainable urban farming practices.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 5 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature5/800/600" data-title="Wildlife Conservation" data-description="Witness the heroic efforts safeguarding endangered species and preserving their natural habitats, ensuring a thriving legacy for wildlife across our globe.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature5/800/600" alt="Wildlife Conservation">
                        <div class="overlay">
                            <h4>Wildlife Conservation</h4>
                            <p>Efforts to protect endangered species and their natural habitats across the globe.</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery Item 6 -->
                <div class="card gallery-item" data-image="https://picsum.photos/seed/nature6/800/600" data-title="The Cycle of Life" data-description="Explore the magical cycle of composting, where organic waste transforms into nutrient-rich soil, nourishing the earth and minimizing landfill impact.">
                    <div class="image-container">
                        <img src="https://picsum.photos/seed/nature6/800/600" alt="Composting">
                        <div class="overlay">
                            <h4>The Cycle of Life</h4>
                            <p>How composting organic waste enriches the soil and reduces landfill contributions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div id="galleryModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <img id="modalImage" src="" alt="">
            <h3 id="modalTitle"></h3>
            <p id="modalDescription"></p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
