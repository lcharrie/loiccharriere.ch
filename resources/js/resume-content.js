/**
 * Resume content displayed by the terminal, read from the JSON rendered by the server (config/resume.php).
 *
 * Blocks have the shape `{ heading: [], body: [] }`: plain strings are echoed as terminal text,
 * `{ html }` entries are echoed as HTML.
 */

const data = JSON.parse(document.getElementById('resume-data').textContent);

const escapeHtml = (text) =>
    text.replace(/[&<>"']/g, (character) => `&#${character.charCodeAt(0)};`);

const strong = (text) => ({ html: `<span class='strong'>${escapeHtml(text)}</span>` });

const point = (text) => `[x] ${text}`;

export const lastUpdated = data.lastUpdated;

export const introduction = data.introduction;

export const experience = data.experience.map((position) => ({
    heading: [position.period, strong(position.title)],
    body: [position.description],
}));

export const projects = data.projects.map((project) => ({
    heading: [
        project.link
            ? {
                  html: `${strong(project.title).html} -link <a href='${escapeHtml(project.link.url)}' target='_blank' rel='noopener'>${escapeHtml(project.link.label)}</a>`,
              }
            : strong(project.title),
    ],
    body: [...(project.summary ? [project.summary] : []), ...project.points.map(point)],
}));

export const education = data.education.map((item) => ({
    heading: [item.period, strong(item.degree), item.school, ...(item.note ? [`!${item.note}`] : [])],
    body: [],
}));

export const languages = data.languages;

export const interests = [...data.interests.items, point(data.interests.summary)];

export const resumeVersions = data.versions;
