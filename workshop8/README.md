# Workshop 8 — Mobile HCI design

## Task 1: Application analysis
- Target users: institute staff and administrators, primarily checking course and student records on their phone.
- Problem: finding, maintaining and validating records is difficult on a small screen with wide tables.
- Core features: authenticated access, owned-course management, shared students, search and record creation.
- Common tasks: find a course, view its details, create a course, find a student, and edit records.
- Frequent information/actions: course name, level, duration, fee, search, add, and back/navigation.

## Tasks 2–5: Screen designs
The 390 × 844 mobile designs use a compact header, bottom navigation (Home, Courses, Students, Profile), a dashboard with primary actions, scannable cards, search, difficulty filtering, sorting, and a clearly labelled course form. Error feedback is placed next to the field; submission success provides a next action. Buttons are at least 44 px tall. Blue/white, slate text, and red error messages provide clear contrast. Example course records are fictional.
The interactive browser preview is in `prototype.html`. Search and filter and form controls work locally in this prototype; it is a design simulation, not an API client.

## Task 6: Prototype workflows
1. Home → Courses → search "Laravel" → filter Easy / sort name → open Laravel Essentials → Details.
2. Home → Add course → submit blank → validation → enter name, duration, fee, select level → save → confirmation.

## Final Figma design and tested prototype

[Workshop 8 — Training Institute Mobile UI](https://www.figma.com/design/WuRu0spIrNW3No8Gsc6Qoc/Workshop-8-%E2%80%94-Training-Institute-Mobile-UI?node-id=0-1&p=f&t=I3flziYlB4XxYXyA-0) — anyone with the link can view. The native Figma file includes 11 editable mobile frames, reusable components, HCI analysis and flow notes. Both workflows were checked in Figma Present mode: course search, filtering, and opening details; and empty-form validation, preset corrections, successful submission and return to a catalogue showing the new course. Preset search and form states simulate user input rather than accepting arbitrary typing.

## Optional: regenerate editable Figma design
A Figma development plugin source is included at `figma-code.js`. Use Figma Desktop:
1. Create a blank Design file.
2. Open Plugins → Development → New plugin; choose a simple Figma Design plugin (no UI) and save the generated manifest in a new local folder.
3. Replace the generated plugin's main JavaScript file with the contents of `figma-code.js` (keep its Figma-generated manifest and ID).
4. Run Plugins → Development → the new plugin. It creates editable frames, text, reusable button components, and click-through prototype links; start Present on the Home frame.
5. Verify the two workflows in Present mode, use Share → Anyone with the link / Can view, then copy the Figma design link for MST.

The browser prototype uses real input fields. The Figma prototype uses predetermined example states rather than actual data entry; tap the first field in the error frame to simulate correcting the form. Sorting/filtering are example-state transitions. The final design is already shared above; the generator remains an optional backup.
