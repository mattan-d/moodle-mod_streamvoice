# Stream Voice

Moodle activity module (`mod_streamvoice`) for an oral defense of submitted work.

A student submits a file. Stream Voice locks that file and asks the student to explain it on camera: preparation time with speaker notes, then a timed recording for each question. Stream transcribes the answers, scores them against a rubric, and checks that the explanation matches the locked file. That recommendation stays with the teacher. The teacher grades the written work and the defense, and the saved final grade is what enters the Moodle gradebook and what the student sees.

The aim is to see that the student understands the work and can justify it. The activity does not try to detect whether a tool wrote the file.

Stream Voice is the activity shell inside Moodle. It does not run on its own. Question generation, recording, transcription and scoring run on [Stream](https://stream-platform.cloud/), a commercial platform operated by the plugin provider, CentricApp. The submitted file, recordings, transcripts and scores are stored and processed there.

## Listing type

This is a paid listing. After the pilot, the essential Stream Voice functions are not free. Ongoing use requires a paid Stream plan from CentricApp, so access is sold through the Moodle Marketplace rather than as a free plugin.

The Moodle plugin code does not itself generate questions, store recordings, transcribe them, or score them. Those steps need a Stream URL and API key. [local_stream](https://moodle.org/plugins/local_stream) (version 2023060700 or later) must be installed, and those two values must be saved in it. Without that, a student cannot lock a file or record a defense.

**What stays free.** A new Stream account can start with a three-month pilot: no credit card and no long-term contract. During those three months the defense functions above are included. When the pilot ends, they stop unless the institution moves to a paid plan. There is no free ongoing tier.

**What it costs after the pilot.** Prices are published on <https://stream-platform.cloud/>. Per month, billed annually (month-to-month price in brackets): Starter $29 ($49), Professional $79 ($129), Advanced $199 ($349). Enterprise is priced for that institution. Published plan limits that affect a defense include transcription time: 1 hour a month on Starter, 5 hours a month on Professional, and unlimited transcription on Advanced. The full quota table (storage, video syncs, and the rest) is on that page.

**How to get access.** Request the account at <https://stream-platform.cloud/>, either the three-month pilot or a paid plan. Stream sends the site URL, for example `https://demo.stream-platform.cloud/`. On that site, open **System settings** (`/admin/settings`) and copy the **Account ID / API Key**. In Moodle, install `local_stream`, open **Site administration → Plugins → Local plugins → Stream**, and save the URL and the key. The same steps are in the [Stream and Moodle guide](https://docs.stream-platform.cloud/en/moodle-integration.html). To keep the service after the pilot, choose a paid plan on the Stream site. Purchase of ongoing access for this plugin is through the Moodle Marketplace.

## For the institution

A short Hebrew overview for the people who run an institution's systems. It uses the real screens: the student defense, the lock, the teacher's grade, and what is written to the gradebook.

[Stream Voice for institutions (1:44)](docs/stream-voice-institutions.mp4)

## Requirements

* Moodle 4.5 through 5.3. The plugin is developed and tested on Moodle 4.5. `version.php` requires Moodle 4.5 (`2024100700`) and supports branches 405 to 503 only.
* The [Stream](https://moodle.org/plugins/local_stream) local plugin, `local_stream` 2023060700 or later.
* A Stream account, as described above. `local_stream` must be installed, and the account's Stream URL and API key must be saved in it.
* A camera and microphone for each student who records a defense.

## Setup

1. Create a Stream account and copy its site URL and API key.
2. Install `local_stream`, then open **Site administration → Plugins → Local plugins → Stream** and save that URL and API key.
3. Copy this directory to `mod/streamvoice` on the Moodle server.
4. Log in as an administrator and open **Site administration → Notifications** to finish installing Stream Voice.
5. Turn editing on in a course and add a **Stream Voice** activity.

## Activity settings

* **Preparation time** and **answer time** are enforced by Stream.
* **Questions based on the submission** is how many questions Stream writes from the file (1 to 8, default 5). **Questions to answer** is how many of those the student chooses (default 3, and never more than the number written). When the two numbers are equal, the student answers every generated question. Fixed questions, one per line, are always asked as well.
* **Rubric** is sent to Stream. If it is empty, Stream scores understanding, justification, consistency with the file, and independent reasoning.
* **Weight of the work grade** and **weight of the defense grade** must add up to 100. The final grade is the work grade times the work weight, plus the defense grade times the defense weight. The defense grade starts from Stream's recommendation, and the teacher can change it.
* A new file can be allowed only before the first recording. After that, the file stays locked.

## What people do

Names and pictures of people are blurred in the screenshots below.

### Students

The student opens the activity, submits a file, and continues into the defense. The activity page shows the submission status and the submitted file. It does not show recordings or the automatic score.

![Student activity page, with the file submitted and a button to continue the defense](docs/images/student-activity.png)

Preparation time shows the first question, a countdown, and speaker notes. Saving the notes ends preparation. Each question is then recorded on camera, with its own countdown. The student does not see the recordings afterwards, and there is no button to refresh a score.

![Preparation screen: a question, a two-minute timer, speaker notes, and the button that starts recording](docs/images/student-prep.png)

When the answers are in, the defense locks. Until the teacher saves a grade, the student only sees that the defense is finished and that the final grade and feedback will appear here.

![Locked defense, before the teacher has saved a grade](docs/images/student-done.png)

After the teacher saves, the same screen shows the final grade and the teacher's feedback. Nothing else from the marking is released.

![The grade and feedback a student sees after the teacher saves](docs/images/student-result.png)

### Teachers

The activity page has the grading summary, **Grade**, and **View all submissions**.

![Teacher activity page, with Grade, View all submissions, and the grading summary](docs/images/teacher-activity.png)

**View all submissions** lists participants, status, the submitted file, Stream's defense score, and the final grade. Grades are not edited on this list. First-letter filters and paging work as they do elsewhere in Moodle.

![Submissions list. The participant column is blurred](docs/images/teacher-submissions.png)

**Grade** opens a full-screen grader. The submitted file is on one side: PDF and images open in the browser, and a Word file is shown as a reading view. The original file can still be downloaded. On the other side the teacher sees Stream's defense score, types a grade for the work and a grade for the defense, and writes feedback. The defense grade is filled in from Stream's score and can be changed. The final grade is shown as it will be saved, for example work × 40% + defense × 60%. Saving writes that grade to the course gradebook and releases the grade and feedback to the student. Recordings and transcripts stay on this screen, for the teacher only.

![Grader: the submitted PDF beside the work grade, the defense grade, and the combined final grade. The recording is blurred](docs/images/teacher-grader.png)

### Administrators

Administrators can see Stream Voice usage (activities, locked submissions, questions, recordings and scores) on the Stream usage report. **Site administration → Plugins → Activity modules → Stream Voice** also has a recording check: it records a few seconds in the browser and plays them back, and it does not upload anything.

## Privacy

Moodle keeps the activity settings and the gradebook grade.

The submitted file, recordings, transcripts, questions and the automatic score are stored on the configured Stream server. See the privacy metadata string in this plugin, and the privacy information of the Stream site you connect.

## Backup and restore

The activity supports Moodle backup and restore, including duplication inside a course. Duplication copies the activity settings. It does not copy student submissions or recordings.

## License

GNU GPL v3 or later. See <https://www.gnu.org/licenses/gpl-3.0.html>.

## Support

CentricApp LTD — <dev@centricapp.co>

* Product page: <https://stream-platform.cloud/#stream-voice>
* Stream for Moodle: <https://moodle.org/plugins/local_stream>
