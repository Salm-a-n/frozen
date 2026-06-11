
import FranchiseFormSection from "@/components/franchise/franchise-form-section";
import db from "@/data/franchise.json";
import Hero from "@/components/common/hero";
import FullWidth from "@/components/common/full-width";

export default function FranchisePage() {
    return (
        <main className="relative  overflow-x-hidden">
            <Hero
                backgroundImage={db.hero.backgroundImage}
                title={db.hero.title}
                description={db.hero.description}
                overlayColor="#65124380"
            />

            <FranchiseFormSection
                backgroundImage={db.applicationForm.backgroundImage}
                title={db.applicationForm.title}
                description={db.applicationForm.description}
                successTitle={db.applicationForm.successTitle}
                successMessage={db.applicationForm.successMessage}
                buttonText={db.applicationForm.buttonText}
                sections={db.applicationForm.sections}
            />

            <FullWidth
                backgroundImage={db.start_journey.backgroundImage}
                title={db.start_journey.title}
                description={db.start_journey.description}
                overlayColor="#65124380"
            />
        </main>
    );
}
