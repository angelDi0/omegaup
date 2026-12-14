<template>
  <div>
    <h1 class="h3 mb-3">{{ T.omegaupTitleAdminGlobalSettings }}</h1>
    <div class="card">
      <div class="card-body">
        <div class="setting-card">
          <font-awesome-icon icon="laptop-code" class="setting-icon" />
          <h5 class="setting-title">{{ T.wordsEphemeralGrader }}</h5>
          <p class="setting-description text-muted mb-0">
            {{ T.ephemeralGraderDescription }}
          </p>
          <div class="setting-control">
            <strong class="mr-3">{{
              enabled
                ? T.ephemeralGraderStatusEnabled
                : T.ephemeralGraderStatusDisabled
            }}</strong>
            <omegaup-toggle-switch
              :checked-value="enabled"
              @update:value="enabled = $event"
            >
              <template #switch-text>
                <span class="sr-only">{{ T.wordsEphemeralGrader }}</span>
              </template>
            </omegaup-toggle-switch>
          </div>
        </div>
      </div>
    </div>
    <div v-if="canManageCertificateSigner" class="card mt-3">
      <div class="card-body">
        <h5>{{ T.certificateSignerTitle }}</h5>
        <p class="text-muted">{{ T.certificateSignerDescription }}</p>
        <form @submit.prevent="saveCertificateSigner">
          <label>{{ T.certificateSignerName }}</label>
          <div class="input-group">
            <input
              v-model="currentCertificateSigner"
              :aria-label="T.certificateSignerName"
              class="form-control"
              data-certificate-signer-name
              maxlength="255"
              required
              type="text"
            />
            <div class="input-group-append">
              <button
                class="btn btn-primary"
                data-certificate-signer-save
                :disabled="!currentCertificateSigner.trim()"
                type="submit"
              >
                {{ T.wordsSaveChanges }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { Vue, Component, Prop, Watch } from 'vue-property-decorator';
import T from '../../lang';
import omegaup_ToggleSwitch from '../ToggleSwitch.vue';

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faLaptopCode } from '@fortawesome/free-solid-svg-icons';
import { library } from '@fortawesome/fontawesome-svg-core';
library.add(faLaptopCode);

@Component({
  components: {
    'font-awesome-icon': FontAwesomeIcon,
    'omegaup-toggle-switch': omegaup_ToggleSwitch,
  },
})
export default class Settings extends Vue {
  T = T;

  @Prop({ default: false }) canManageCertificateSigner!: boolean;
  @Prop({ default: '' }) certificateSigner!: string;
  @Prop({ default: true }) ephemeralGraderEnabled!: boolean;

  currentCertificateSigner = this.certificateSigner;
  enabled = this.ephemeralGraderEnabled;

  @Watch('certificateSigner')
  onCertificateSignerChanged(value: string): void {
    this.currentCertificateSigner = value;
  }

  @Watch('enabled')
  onEnabledChanged(newValue: boolean): void {
    this.$emit('update-ephemeral-grader', newValue);
  }

  saveCertificateSigner(): void {
    this.$emit(
      'update-certificate-signer',
      this.currentCertificateSigner.trim(),
    );
  }
}
</script>

<style lang="scss" scoped>
.setting-card {
  display: grid;
  grid-template-columns: auto 1fr auto;
  grid-template-areas:
    'icon title control'
    'icon description control';
  column-gap: 1rem;
  align-items: center;
}

.setting-icon {
  grid-area: icon;
  font-size: 1.5rem;
  color: var(--admin-dashboard-setting-icon-color);
}

.setting-title {
  grid-area: title;
  align-self: end;
  margin-bottom: 0.25rem;
}

.setting-description {
  grid-area: description;
  align-self: start;
}

.setting-control {
  grid-area: control;
  display: flex;
  align-items: center;
  justify-content: flex-end;

  .switch-container {
    width: auto;
    margin-bottom: 0;
    flex-shrink: 0;
  }
}

@media (max-width: 767.98px) {
  .setting-card {
    grid-template-columns: auto 1fr;
    grid-template-areas:
      'icon title'
      'description description'
      'control control';
    row-gap: 0.75rem;
  }

  .setting-title {
    align-self: center;
    margin-bottom: 0;
  }

  .setting-control {
    justify-content: space-between;
    border-top: 1px solid var(--admin-dashboard-sidebar-border-color);
    padding-top: 0.75rem;
  }
}
</style>
