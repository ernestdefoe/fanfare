import app from 'flarum/admin/app';
import m from 'mithril';
import Extend from 'flarum/common/extenders';
import type Mithril from 'mithril';
import type AdminPage from 'flarum/admin/components/AdminPage';
import Occasions, { type OccasionsData } from './Occasions';
import Milestones from './Milestones';
import CustomizeButton from './CustomizeButton';
import Look from './models/Look';
import extractText from 'flarum/common/utils/extractText';

const NS = 'ernestdefoe-fanfare';
const t = (key: string, params: Record<string, unknown> = {}) => app.translator.trans(`${NS}.admin.settings.${key}`, params);
/** What the server tells the settings page: the catalogue, Festoon's days, Syllabus and the timezone. */
export interface FanfareAdminData extends OccasionsData {
  datlechin?: boolean;
  syllabus?: boolean;
  rosette?: boolean;
}

const data = (): FanfareAdminData => (app.data.fanfareAdmin as FanfareAdminData | undefined) || {};

export default [
  new Extend.Store().add('fanfare-looks', Look),
  new Extend.Admin()
    .permission(
      () => ({
        icon: 'fas fa-cake-candles',
        label: app.translator.trans(`${NS}.admin.permissions.view_people`),
        permission: `${NS}.viewPeople`,
        allowGuest: true,
      }),
      'view'
    )
    .permission(() => ({ icon: 'fas fa-gift', label: app.translator.trans(`${NS}.admin.permissions.wish`), permission: `${NS}.wish` }), 'reply')
    // Called with the settings page as `this`, which owns the setting streams.
    .customSetting(function (this: AdminPage) {
      return <Occasions setting={this.setting(`${NS}.occasions`)} data={data()} />;
    }, 100)
    .customSetting(() => <h3 className="FanfareAdmin-heading">{t('people_heading')}</h3>, 90)
    .customSetting(() => <p className="helpText">{data().datlechin ? t('datlechin_help') : t('people_help')}</p>, 89)
    .setting(() => ({ setting: `${NS}.milestones`, type: 'boolean', label: t('milestones') }), 88)
    .setting(() => ({ setting: `${NS}.forum_birthday`, type: 'date', label: t('forum_birthday'), help: t('forum_birthday_help') }), 87)
    // Course completions: only while Syllabus is enabled.
    .customSetting(() => (data().syllabus ? <h3 className="FanfareAdmin-heading">{t('courses_heading')}</h3> : null), 80)
    .customSetting(() => (data().syllabus ? <p className="helpText">{t('courses_help')}</p> : null), 79)
    .setting(() => (data().syllabus ? { setting: `${NS}.courses`, type: 'boolean', label: t('courses') } : null), 78)
    .setting(
      () =>
        data().syllabus ? { setting: `${NS}.courses_public`, type: 'boolean', label: t('courses_public'), help: t('courses_public_help') } : null,
      77
    )
    .customSetting(() => (data().syllabus ? m(CoursePreview) : null), 76)
    // Contest winners: only while Rosette is enabled.
    .customSetting(() => (data().rosette ? <h3 className="FanfareAdmin-heading">{t('contests_heading')}</h3> : null), 75)
    .customSetting(() => (data().rosette ? <p className="helpText">{t('contests_help')}</p> : null), 74)
    .setting(() => (data().rosette ? { setting: `${NS}.contests`, type: 'boolean', label: t('contests') } : null), 73.5)
    .customSetting(() => (data().rosette ? m(ContestPreview) : null), 73)
    // All-time milestones; reached Community Goals are celebrated too, when it's installed.
    .customSetting(function (this: AdminPage) {
      return <Milestones setting={this.setting(`${NS}.community_milestones`)} data={data()} />;
    }, 72)
    .customSetting(() => <h3 className="FanfareAdmin-heading">{t('effects_heading')}</h3>, 70)
    .customSetting(() => <p className="helpText">{t('effects_help')}</p>, 69)
    .setting(
      () => ({
        setting: `${NS}.intensity`,
        type: 'select',
        label: t('intensity'),
        options: { subtle: t('intensity_subtle'), festive: t('intensity_festive'), full: t('intensity_full') },
      }),
      68
    )
    .setting(() => ({ setting: `${NS}.once_a_day`, type: 'boolean', label: t('once_a_day') }), 67)
    .setting(() => ({ setting: `${NS}.quiet_from`, type: 'time', label: t('quiet_from') }), 66)
    .setting(() => ({ setting: `${NS}.quiet_to`, type: 'time', label: t('quiet_to'), help: t('quiet_help') }), 65)
    .setting(() => ({ setting: `${NS}.timezone`, type: 'text', label: t('timezone'), help: t('timezone_help'), placeholder: data().timezone }), 64),
];

/** Preview and Customize for a moment that comes from another extension: a course completion, a contest win. */
function preview(occasion: string, label: string, heading: string): Mithril.Component {
  return {
    view: () => (
      <p className="FanfareOccasions-people">
        <a className="Button Button--flat" href={`${app.forum.attribute('baseUrl')}/?fanfare=${occasion}`} target="_blank" rel="noopener">
          <i className="fas fa-eye" aria-hidden="true" /> {t(label)}
        </a>
        <CustomizeButton occasion={occasion} label={extractText(t(heading))} />
      </p>
    ),
  };
}

const CoursePreview = preview('course', 'preview_course', 'courses_heading');
const ContestPreview = preview('contest', 'preview_contest', 'contests_heading');
