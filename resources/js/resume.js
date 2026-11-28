import $ from 'jquery';
import terminalFactory from 'jquery.terminal';
import {
    education,
    experience,
    interests,
    introduction,
    languages,
    lastUpdated,
    projects,
    resumeVersions,
} from './resume-content';

terminalFactory(window, $);

const PROMPT = '[[b;#39b54a;]loiccharriere@127.0.0.1:/home/loic] $ ';
const LANGUAGE_NAME_WIDTH = 28;
const PROGRESS_BAR_WIDTH = 10;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let isAnimating = false;

const delay = (milliseconds) => new Promise((resolve) => setTimeout(resolve, prefersReducedMotion ? 0 : milliseconds));

const compileButtons = () =>
    `[${resumeVersions.map((version) => `<button class='btn-cmd' data-cmd='compile ${version}'>${version}</button>`).join('|')}]`;

const fromTemplate = (id) => $($(`#${id}`).html());

/**
 * Echo a plain string or an `{ html }` entry.
 */
function echoEntry(shell, entry) {
    shell.echo(typeof entry === 'string' ? entry : $(entry.html));
}

function echoHeader(shell, title) {
    shell.echo($(`<span class='section-header'>${title}</span>`));
}

/**
 * Print a section made of several blocks, separated by a "$" line.
 */
async function printBlocks(shell, title, blocks) {
    echoHeader(shell, title);
    await delay(100);

    for (const [index, block] of blocks.entries()) {
        const isLast = index === blocks.length - 1;

        if (index > 0) {
            shell.echo('$');
        }

        block.heading.forEach((entry) => echoEntry(shell, entry));

        if (block.body.length > 0) {
            await delay(50);
            block.body.forEach((entry) => echoEntry(shell, entry));
        }

        await delay(isLast ? 200 : 100);
    }

    return '$';
}

/**
 * Print a section whose content is a single block of entries or a template.
 */
async function printSection(shell, title, render) {
    echoHeader(shell, title);
    await delay(100);
    render();
    await delay(200);

    return '$';
}

function renderProgressBar(name, percent) {
    const size = Math.round((PROGRESS_BAR_WIDTH * percent) / 100);

    return `${name.padEnd(LANGUAGE_NAME_WIDTH)} [${'#'.repeat(size)}${'-'.repeat(PROGRESS_BAR_WIDTH - size)}] ${percent}%`;
}

function animateProgressBar(shell, name, max) {
    if (prefersReducedMotion) {
        shell.echo(renderProgressBar(name, max));

        return Promise.resolve();
    }

    return new Promise((resolve) => {
        let percent = 0;

        (function step() {
            percent += 2;
            shell.set_prompt(renderProgressBar(name, percent));

            if (percent < max) {
                setTimeout(step, 10);
            } else {
                shell.echo(renderProgressBar(name, max));
                resolve();
            }
        })();
    });
}

$(() => {
    const shell = $('#terminal').terminal(
        {
            contact: () => printSection(shell, 'contact', () => shell.echo(fromTemplate('cmd-contact'))),
            experience: () => printBlocks(shell, 'experience', experience),
            projects: () => printBlocks(shell, 'projects', projects),
            education: () => printBlocks(shell, 'education', education),
            skills: () => printSection(shell, 'skills', () => shell.echo(fromTemplate('cmd-skills'))),
            languages() {
                echoHeader(shell, 'languages');
                shell.pause(true);
                const prompt = shell.get_prompt();
                isAnimating = true;

                languages
                    .reduce(
                        (previous, language) => previous.then(() => animateProgressBar(shell, language.name, language.level)),
                        Promise.resolve(),
                    )
                    .then(() => {
                        shell.set_prompt('');

                        return delay(200);
                    })
                    .then(() => {
                        shell.echo('$').set_prompt(prompt);
                        shell.resume();
                        isAnimating = false;
                    });
            },
            interests: () => printSection(shell, 'interests', () => interests.forEach((entry) => echoEntry(shell, entry))),
            compile(version) {
                if (resumeVersions.includes(version)) {
                    window.open(`/resume/${version}`);

                    return;
                }

                this.error('compile: argument missing.');
                this.echo($(`<div>usage: compile ${compileButtons()}</div>`));
                this.echo('$');
            },
            async help() {
                shell.echo(`Last updated on ${lastUpdated}.`);
                shell.echo($("<div>Type '<button class='btn-cmd' data-cmd='resume'>resume</button>' to view all.</div>"));
                shell.echo($(`<div>Type 'compile ${compileButtons()}' to view the PDF version.</div>`));
                shell.echo($("<div>Type '<button class='btn-cmd' data-cmd='help'>help</button>' to view this list.</div>"));
                shell.echo('');
                shell.echo(fromTemplate('cmd-list'));
                await delay(200);

                return '';
            },
            resume() {
                ['contact', 'experience', 'projects', 'education', 'skills', 'languages', 'interests'].forEach((command) =>
                    this.exec(command),
                );
            },
        },
        {
            checkArity: false,
            completion: true,
            greetings: `${$('#greetings').html()}\n${introduction}\n`,
            prompt: PROMPT,
            tabindex: 0,
            onClear() {
                setTimeout(() => {
                    this.greetings();
                    this.exec('help', true);
                }, 300);
            },
            onCommandNotFound(command) {
                this.error(`${command}: command not found.`);
                this.echo($("<div>Type '<button class='btn-cmd' data-cmd='help'>help</button>' to get a list of commands.</div>"));
                this.echo('$');
            },
            keydown() {
                if (isAnimating) {
                    return false;
                }
            },
        },
    );

    shell.exec('help', true);

    $(document).on('click', '.btn-cmd', function () {
        shell.exec(this.dataset.cmd);
    });
});
